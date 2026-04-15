<?php

namespace App\Http\Controllers;

use App\Models\Pack;
use App\Models\Subscription;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PackController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display all packs for selection
     */
    public function index()
    {
        $packs = Pack::where('is_active', true)->get();
        return view('packs.index', compact('packs'));
    }

    /**
     * Store a new subscription with payment (Sale)
     */
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'pack_id' => 'required|exists:packs,id',
            'phone' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'start_date' => 'required|date|date_format:Y-m-d',
            'end_date' => 'required|date|date_format:Y-m-d|after:start_date',
            'mode_paiement' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $pack = Pack::where('is_active', true)->findOrFail($validated['pack_id']);

            // Create the subscription with user-provided dates
            $subscription = Subscription::create([
                'pack_id' => $validated['pack_id'],
                'phone' => $validated['phone'],
                'name' => $validated['name'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
            ]);

            // Create the sale (payment) linked to the subscription
            $sale = Sale::create([
                'total' => $pack->amount,
                'mode_paiement' => $validated['mode_paiement'],
                'subscription_id' => $subscription->id,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Souscription créée avec succès',
                'subscription' => $subscription,
                'sale' => $sale,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get all packs as JSON (for API)
     */
    public function getPacks()
    {
        $packs = Pack::where('is_active', true)->get();
        return response()->json($packs);
    }

    /**
     * Get a specific pack details
     */
    public function getPackDetails($packId)
    {
        $pack = Pack::findOrFail($packId);
        return response()->json($pack);
    }

    /**
     * Display all subscriptions
     */
    public function subscriptions()
    {
        $subscriptions = Subscription::with('pack', 'sale')->orderBy('start_date', 'desc')->get();
        return view('packs.subscriptions', compact('subscriptions'));
    }

    /**
     * Display pack management page
     */
    public function manage()
    {
        $this->authorize('packs.manage');
        $packs = Pack::orderBy('created_at', 'desc')->get();
        return view('packs.manage', compact('packs'));
    }

    /**
     * Store a new pack
     */
    public function storePack(Request $request)
    {
        $this->authorize('packs.create');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);

        try {
            Pack::create($validated);
            return response()->json([
                'success' => true,
                'message' => 'Pack créé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Update a pack
     */
    public function updatePack(Request $request, $packId)
    {
        $this->authorize('packs.edit');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);

        try {
            $pack = Pack::findOrFail($packId);
            $pack->update($validated);
            return response()->json([
                'success' => true,
                'message' => 'Pack modifié avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Toggle pack active status
     */
    public function togglePack($packId)
    {
        $this->authorize('packs.toggle');

        try {
            $pack = Pack::findOrFail($packId);
            $pack->is_active = !$pack->is_active;
            $pack->save();
            return response()->json([
                'success' => true,
                'message' => $pack->is_active ? 'Pack activé' : 'Pack désactivé',
                'is_active' => $pack->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Search subscriptions with filters
     */
    public function searchSubscriptions(Request $request)
    {
        $query = Subscription::with('pack', 'sale');

        if ($request->filled('phone')) {
            $query->where('phone', 'like', '%' . $request->phone . '%');
        }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        $subscriptions = $query->orderBy('start_date', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $subscriptions
        ]);
    }
}
