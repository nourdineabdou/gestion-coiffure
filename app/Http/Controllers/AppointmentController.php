<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Appointment;
use App\Models\Service;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        $overdueAppointments = Appointment::with('services')
            ->where('statut_paiement', 'en_attente')
            ->where('statut', 'en_attente')
            ->get()
            ->filter(fn($a) => $a->isOverdue())
            ->values();

        $soonAppointments = Appointment::with('services')
            ->where('statut_paiement', 'en_attente')
            ->where('statut', 'en_attente')
            ->where('date', $now->toDateString())
            ->get()
            ->filter(fn($a) => $a->isSoon())
            ->values();

        $appointments = Appointment::with('services')
            ->orderBy('date', 'desc')
            ->orderBy('heure', 'desc')
            ->paginate(15);

        $services = Service::orderBy('nom')->get();

        return view('appointments.index', compact(
            'appointments', 'services', 'overdueAppointments', 'soonAppointments'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_nom'       => 'required|string|max:255',
            'client_telephone' => 'nullable|string|max:30',
            'date'             => 'required|date',
            'heure'            => 'required|date_format:H:i',
            'services'         => 'required|array|min:1',
            'services.*'       => 'exists:services,id',
            'remise'           => 'nullable|numeric|min:0',
            'note'             => 'nullable|string|max:500',
        ]);

        $appointment = Appointment::create([
            'client_nom'       => $data['client_nom'],
            'client_telephone' => $data['client_telephone'] ?? null,
            'date'             => $data['date'],
            'heure'            => $data['heure'],
            'statut'           => 'en_attente',
            'remise'           => $data['remise'] ?? 0,
            'statut_paiement'  => 'en_attente',
            'note'             => $data['note'] ?? null,
        ]);

        $appointment->services()->sync($data['services']);

        return redirect()->route('appointments.index')
            ->with('success', 'Rendez-vous enregistré pour ' . $data['client_nom']);
    }

    /** Marquer comme payé + créer entrée vente pour le rapport */
    public function pay(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'remise'        => 'nullable|numeric|min:0',
            'mode_paiement' => 'required|in:cash,bankili,masrivi',
        ]);

        $remise = (float) ($data['remise'] ?? $appointment->remise ?? 0);
        $modePaiement = $data['mode_paiement'];

        $appointment->update([
            'statut_paiement' => 'paye',
            'statut'          => 'terminé',
            'remise'          => $remise,
            'mode_paiement'   => $modePaiement,
        ]);

        $appointment->load('services');
        $totalBrut = $appointment->totalBrut();
        $totalNet  = $appointment->totalNet();

        // Créer la vente pour le rapport journalier
        DB::beginTransaction();
        try {
            $saleId = DB::table('sales')->insertGetId([
                'total'          => $totalNet,
                'mode_paiement'  => $modePaiement,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // Distribuer la remise proportionnellement par service
            foreach ($appointment->services as $service) {
                $proportion   = $totalBrut > 0 ? ($service->prix / $totalBrut) : 0;
                $adjustedPrice = max(0, round($service->prix - ($remise * $proportion), 2));

                DB::table('service_sale')->insert([
                    'sale_id'    => $saleId,
                    'service_id' => $service->id,
                    'price'      => $adjustedPrice,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Lier la vente au RDV
            $appointment->update(['sale_id' => $saleId]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de l\'enregistrement de la vente : ' . $e->getMessage()]);
        }

        // Construire le reçu (même structure que POS)
        $receipt = [
            'type'             => 'rdv',
            'rdv_id'           => $appointment->id,
            'sale_id'          => $saleId,
            'date'             => now()->format('d/m/Y H:i'),
            'rdv_date'         => $appointment->date->format('d/m/Y') . ' à ' . Carbon::parse($appointment->heure)->format('H:i'),
            'client_nom'       => $appointment->client_nom,
            'client_telephone' => $appointment->client_telephone,
            'mode_paiement'    => $modePaiement,
            'services'         => $appointment->services->map(fn($s) => [
                'name' => $s->nom,
                'prix' => (float) $s->prix,
            ])->toArray(),
            'remise'           => $remise,
            'total_brut'       => $totalBrut,
            'total'            => $totalNet,
        ];

        return redirect()->route('appointments.index')
            ->with('success', 'Paiement enregistré pour ' . $appointment->client_nom)
            ->with('rdv_receipt', $receipt);
    }

    /** Ticket pour un RDV déjà payé : recharge le reçu via session */
    public function ticket(Appointment $appointment)
    {
        $appointment->load('services');

        $receipt = [
            'type'             => 'rdv',
            'rdv_id'           => $appointment->id,
            'sale_id'          => $appointment->sale_id,
            'date'             => now()->format('d/m/Y H:i'),
            'rdv_date'         => $appointment->date->format('d/m/Y') . ' à ' . Carbon::parse($appointment->heure)->format('H:i'),
            'client_nom'       => $appointment->client_nom,
            'client_telephone' => $appointment->client_telephone,
            'mode_paiement'    => $appointment->mode_paiement,
            'services'         => $appointment->services->map(fn($s) => [
                'name' => $s->nom,
                'prix' => (float) $s->prix,
            ])->toArray(),
            'remise'           => (float) $appointment->remise,
            'total_brut'       => $appointment->totalBrut(),
            'total'            => $appointment->totalNet(),
        ];

        return redirect()->route('appointments.index')
            ->with('rdv_receipt', $receipt);
    }

    /** Annuler (sans supprimer) */
    public function cancel(Appointment $appointment)
    {
        $appointment->update(['statut' => 'annulé']);
        return back()->with('success', 'Rendez-vous annulé.');
    }

    /** Supprimer (uniquement les RDV annulés ou payés) */
    public function destroy(Appointment $appointment)
    {
        $appointment->services()->detach();
        $appointment->delete();
        return back()->with('success', 'Rendez-vous supprimé.');
    }
}
