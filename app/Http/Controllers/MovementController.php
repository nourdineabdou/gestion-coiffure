<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movement;
use App\Models\Product;

class MovementController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Movement::with('product');

        // filter by type (in/out)
        if ($request->filled('type') && in_array($request->type, ['in', 'out'])) {
            $query->where('type', $request->type);
        }

        // filter by date range (yyyy-mm-dd)
        if ($request->filled('from')) {
            $query->whereDate('movement_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('movement_date', '<=', $request->to);
        }

        $movements = $query->orderBy('movement_date', 'desc')->get();
        $products = Product::orderBy('nom')->get();

        $filters = [
            'type' => $request->type ?? '',
            'from' => $request->from ?? '',
            'to' => $request->to ?? '',
        ];

        return view('movements.index', compact('movements', 'products', 'filters'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()?->can('mouvements.creer'), 403, 'Action non autorisée.');

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'movement_date' => 'required|date',
        ]);

        $movement = Movement::create([
            'product_id' => $request->product_id,
            'type' => $request->type,
            'quantity' => $request->quantity,
            'movement_date' => $request->movement_date,
            'note' => $request->note,
        ]);

        // Optionnel: mettre à jour le stock
        $product = Product::find($request->product_id);
        if ($product) {
            if ($request->type === 'in') {
                $product->increment('stock', $request->quantity);
            } else {
                $product->decrement('stock', $request->quantity);
            }
        }

        return redirect()->route('movements.index')->with('success', 'Mouvement enregistré');
    }

    public function destroy(Movement $movement)
    {
        abort_unless(auth()->user()?->can('mouvements.supprimer'), 403, 'Action non autorisée.');

        // Optionnel: ajuster le stock inverse
        $product = $movement->product;
        if ($product) {
            if ($movement->type === 'in') {
                $product->decrement('stock', $movement->quantity);
            } else {
                $product->increment('stock', $movement->quantity);
            }
        }

        $movement->delete();
        return back()->with('success', 'Mouvement supprimé');
    }
}
