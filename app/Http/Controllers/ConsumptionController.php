<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConsumptionController extends Controller
{
    /**
     * Affiche le formulaire de saisie de consommation et l'historique.
     */
    public function index(Request $request)
    {
        // Only service products
        $products = Product::where('use_for_service', true)->orderBy('nom')->get();

        // History: movements of type 'consumption', paginated, filterable by date
        $historyQuery = Movement::with('product')
            ->where('type', 'consumption')
            ->orderByDesc('movement_date');

        if ($request->filled('from')) {
            $historyQuery->whereDate('movement_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $historyQuery->whereDate('movement_date', '<=', $request->to);
        }

        $history = $historyQuery->paginate(30)->withQueryString();

        return view('consumptions.index', compact('products', 'history'));
    }

    /**
     * Enregistre la consommation journalière.
     * Un mouvement 'consumption' est créé pour chaque produit avec qty > 0.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date'          => 'required|date',
            'quantities'    => 'required|array',
            'quantities.*'  => 'integer|min:0',
            'notes'         => 'nullable|array',
            'notes.*'       => 'nullable|string|max:255',
        ]);

        $date       = $request->date;
        $quantities = $request->quantities;   // keyed by product_id
        $notes      = $request->notes ?? [];

        $processed = 0;
        $errors    = [];

        DB::beginTransaction();
        try {
            foreach ($quantities as $productId => $qty) {
                $qty = (int) $qty;
                if ($qty <= 0) continue;

                $product = Product::where('id', $productId)
                    ->where('use_for_service', true)
                    ->first();

                if (!$product) continue;

                if ($product->stock !== null && $product->stock < $qty) {
                    $errors[] = "Stock insuffisant pour « {$product->nom} » (stock : {$product->stock}, demandé : {$qty}).";
                    continue;
                }

                Movement::create([
                    'product_id'    => $productId,
                    'type'          => 'consumption',
                    'quantity'      => $qty,
                    'movement_date' => $date . ' ' . now()->format('H:i:s'),
                    'note'          => trim(($notes[$productId] ?? '') . ' — Consommation service ' . $date),
                ]);

                $product->decrement('stock', $qty);
                $processed++;
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur : ' . $e->getMessage()]);
        }

        if (!empty($errors)) {
            return back()
                ->with('warning', implode(' | ', $errors))
                ->with('success', $processed > 0 ? "{$processed} produit(s) enregistré(s)." : null);
        }

        if ($processed === 0) {
            return back()->with('warning', 'Aucune quantité saisie (toutes à 0).');
        }

        return redirect()->route('consumptions.index')
            ->with('success', "{$processed} consommation(s) enregistrée(s) et stock mis à jour.");
    }
}
