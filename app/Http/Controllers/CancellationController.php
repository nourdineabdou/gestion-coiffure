<?php

namespace App\Http\Controllers;

use App\Models\CancellationRequest;
use App\Models\Sale;
use App\Models\Subscription;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CancellationController extends Controller
{
    /**
     * Liste des demandes d'annulation.
     * Admin : toutes les demandes.
     * Caisse : uniquement les siennes.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $tab  = $request->input('tab', 'pending');

        $query = CancellationRequest::with('requester', 'reviewer')
            ->orderByDesc('created_at');

        if (!$user->hasRole('admin')) {
            $query->where('requested_by', $user->id);
        }

        if ($tab === 'pending') {
            $query->where('status', 'pending');
        } elseif ($tab === 'history') {
            $query->whereIn('status', ['approved', 'rejected']);
        }

        $requests = $query->paginate(20)->withQueryString();

        // Recent sales (last 7 days, active only) for the request form
        $recentSales = Sale::where('status', 'active')
            ->where('created_at', '>=', now()->subDays(7))
            ->orderByDesc('created_at')
            ->get();

        // Recent subscriptions (active only)
        $recentSubscriptions = Subscription::with('pack')
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->take(50)
            ->get();

        $pendingCount = CancellationRequest::where('status', 'pending')
            ->when(!$user->hasRole('admin'), fn($q) => $q->where('requested_by', $user->id))
            ->count();

        return view('cancellations.index', compact(
            'requests',
            'recentSales',
            'recentSubscriptions',
            'tab',
            'pendingCount'
        ));
    }

    /**
     * Soumettre une demande d'annulation (caissier ou admin).
     */
    public function store(Request $request)
    {
        $request->validate([
            'cancellable_type' => 'required|in:sale,subscription',
            'cancellable_id'   => 'required|integer|min:1',
            'note'             => 'required|string|max:500',
        ]);

        $type = $request->cancellable_type;
        $id   = $request->cancellable_id;

        // Verify the record exists and is active
        if ($type === 'sale') {
            $record = Sale::where('id', $id)->where('status', 'active')->first();
            if (!$record) {
                return back()->withErrors(['cancellable_id' => 'Vente introuvable ou déjà annulée.']);
            }
        } else {
            $record = Subscription::where('id', $id)->where('status', 'active')->first();
            if (!$record) {
                return back()->withErrors(['cancellable_id' => 'Souscription introuvable ou déjà annulée.']);
            }
        }

        // Prevent duplicate pending requests
        $exists = CancellationRequest::where('cancellable_type', $type)
            ->where('cancellable_id', $id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return back()->withErrors(['cancellable_id' => 'Une demande d\'annulation est déjà en attente pour cet enregistrement.']);
        }

        CancellationRequest::create([
            'cancellable_type' => $type,
            'cancellable_id'   => $id,
            'note'             => $request->note,
            'requested_by'     => Auth::id(),
            'status'           => 'pending',
        ]);

        return redirect()->route('cancellations.index')
            ->with('success', 'Demande d\'annulation soumise. En attente de validation par l\'administrateur.');
    }

    /**
     * Approuver une demande (admin uniquement).
     */
    public function approve(Request $request, CancellationRequest $cancellation)
    {
        $request->validate([
            'review_note' => 'nullable|string|max:500',
        ]);

        if (!$cancellation->isPending()) {
            return back()->withErrors(['error' => 'Cette demande a déjà été traitée.']);
        }

        DB::beginTransaction();
        try {
            if ($cancellation->cancellable_type === 'sale') {
                $sale = Sale::findOrFail($cancellation->cancellable_id);
                $sale->update(['status' => 'cancelled']);

                // Restore product stock
                $products = DB::table('product_sale')->where('sale_id', $sale->id)->get();
                foreach ($products as $p) {
                    Product::where('id', $p->product_id)->increment('stock', $p->quantite);
                }
            } else {
                $subscription = Subscription::findOrFail($cancellation->cancellable_id);
                $subscription->update(['status' => 'cancelled']);
            }

            $cancellation->update([
                'status'      => 'approved',
                'reviewed_by' => Auth::id(),
                'review_note' => $request->review_note,
                'reviewed_at' => now(),
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de l\'approbation : ' . $e->getMessage()]);
        }

        return redirect()->route('cancellations.index')
            ->with('success', 'Annulation approuvée. Le stock a été restauré si applicable.');
    }

    /**
     * Rejeter une demande (admin uniquement).
     */
    public function reject(Request $request, CancellationRequest $cancellation)
    {
        $request->validate([
            'review_note' => 'nullable|string|max:500',
        ]);

        if (!$cancellation->isPending()) {
            return back()->withErrors(['error' => 'Cette demande a déjà été traitée.']);
        }

        $cancellation->update([
            'status'      => 'rejected',
            'reviewed_by' => Auth::id(),
            'review_note' => $request->review_note,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('cancellations.index')
            ->with('success', 'Demande d\'annulation rejetée.');
    }
}
