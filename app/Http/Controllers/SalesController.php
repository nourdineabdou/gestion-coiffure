<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\Movement;
use Illuminate\Support\Facades\Log;
// Appointment model not used anymore (customers removed from scope)

class SalesController extends Controller
{
    public function store(Request $request)
    {
        //dd($request->all());
        $data = $request->validate([
            'mode_paiement' => 'required|string',
            // require products array when services is not present and vice-versa
            'products' => 'sometimes|array|required_without:services',
            'services' => 'sometimes|array|required_without:products',
        ]);

        // remove debug dump

        $products = $request->input('products', []);
        $services = $request->input('services', []);

       // dd($products,$request->products);

        // Prepare receipt arrays to flash after successful save
        $receipt_products = [];
        $receipt_services = [];

        $total = 0;
        foreach($products as $p){ $total += (float)($p['prix'] ?? $p['price'] ?? 0) * (int)($p['qty'] ?? 0); }
        foreach($services as $s){ $total += (float)($s['prix'] ?? 0); }

        DB::beginTransaction();
        try {
                $saleId = DB::table('sales')->insertGetId([
                    'total' => $total,
                    'mode_paiement' => $request->mode_paiement,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            if (!empty($products)) {

                foreach($products as $p){
                    //dd($p);
                $prodId = intval($p['id']);
                $qty = intval($p['qty']);
                $price = floatval($p['prix'] ?? $p['price'] ?? 0);
                $subtotal = $price * $qty;

                if (Schema::hasTable('products')){
                    $product = Product::find($prodId);
                    if(!$product){
                        throw new \Exception('Produit introuvable (id: '.$prodId.').');
                    }
                    if($product->stock !== null && $product->stock < $qty){
                        throw new \Exception('Stock insuffisant pour le produit: '.$product->nom);
                    }
                    // safe decrement
                    $product->decrement('stock', $qty);
                }

                if (Schema::hasTable('product_sale')){
                    DB::table('product_sale')->insert([
                        'sale_id' => $saleId,
                        'product_id' => $prodId,
                        'quantite' => $qty,
                        'prix' => $price,
                    ]);
                    // create automatic stock movement (sortie) if movements table exists
                    if (Schema::hasTable('movements')) {
                        try {
                            Movement::create([
                                'product_id' => $prodId,
                                'sale_id' => $saleId,
                                'type' => 'out',
                                'quantity' => $qty,
                                'movement_date' => now(),
                                'note' => 'Vente #' . $saleId,
                            ]);
                        } catch (\Exception $e) {
                            Log::error('Failed to create movement for sale', [
                                'sale_id' => $saleId,
                                'product_id' => $prodId,
                                'quantity' => $qty,
                                'error' => $e->getMessage(),
                            ]);
                        }
                    }
                    // add to receipt (use 'prix' key for front-end)
                    $receipt_products[] = [
                        'name' => isset($product) ? ($product->nom ?? 'Produit') : 'Produit',
                        'qty' => $qty,
                        'prix' => $price,
                        'subtotal' => $subtotal,
                    ];
                }
                }
            }

            if (!empty($services)) {
                foreach($services as $s){

                $svcId = intval($s['id']);
                $prix = floatval($s['prix'] ?? ($s['price'] ?? 0));
                // appointments are not used anymore; we don't mark them as paid

                    if (Schema::hasTable('service_sale')){
                    DB::table('service_sale')->insert([
                        'sale_id' => $saleId,
                        'service_id' => $svcId,
                        'price' => $prix,
                    ]);
                    // resolve service name if possible
                    $svcName = null;
                    if (Schema::hasTable('services')){
                        try{
                            $svcName = DB::table('services')->where('id', $svcId)->value('nom');
                        }catch(\Exception $e){
                            $svcName = null;
                        }
                    }
                    $receipt_services[] = [
                        'name' => $svcName ?: ('Service #'.$svcId),
                        'prix' => $prix,
                    ];
                }
                }
            }

            DB::commit();

            // build receipt data and flash to session for the POS to display
            $receipt = [
                'sale_id' => $saleId,
                'date' => now()->toDateTimeString(),
                'mode_paiement' => $request->mode_paiement,
                'products' => $receipt_products,
                'services' => $receipt_services,
                'total' => $total,
            ];

            return redirect()->back()->with('success', 'Vente enregistrée.')->with('receipt', $receipt);
        } catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Erreur lors de l enregistrement: '.$e->getMessage()]);
        }
    }
}
