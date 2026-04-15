<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('nom')->paginate(20);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
        ]);
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('products', 'public');
            $data['photo'] = $path;
        }

        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Produit ajouté.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
        ]);
        // Do not allow manual stock modification here; stock is managed by movements/sales
        if ($request->hasFile('photo')) {
            // remove old photo if exists
            if (!empty($product->photo)) {
                Storage::disk('public')->delete($product->photo);
            }
            $path = $request->file('photo')->store('products', 'public');
            $data['photo'] = $path;
        }

        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product)
    {
        if (!empty($product->photo)) {
            Storage::disk('public')->delete($product->photo);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produit supprimé.');
    }

    /**
     * AJAX search for products (Select2 style).
     */
    public function search(Request $request)
    {
        $q = $request->query('q', '');
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 20;

        $query = Product::query();
        if ($q !== '') {
            $query->where('nom', 'like', "%{$q}%");
        }

        $total = $query->count();
        $items = $query->orderBy('nom')->skip(($page-1)*$perPage)->take($perPage)->get();

        $results = $items->map(function($p){
            $img = null;
            if(!empty($p->image)) $img = asset('storage/'.$p->image);
            else if(!empty($p->photo)) $img = asset('storage/'.$p->photo);
            else $img = asset('images/default-product.svg');
            return [
                'id' => $p->id,
                'text' => $p->nom . ' — ' . number_format($p->prix,2) . ' MRU',
                'nom' => $p->nom,
                'prix' => $p->prix,
                'stock' => $p->stock,
                'thumb' => $img,
            ];
        });

        return response()->json([
            'items' => $results,
            'more' => ($page * $perPage) < $total
        ]);
    }
}
