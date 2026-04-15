<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockAlert;
use Illuminate\Support\Facades\DB;

class StockAlertController extends Controller
{
    public function index(Request $request)
    {
        $alerts = StockAlert::with('product','user')->orderBy('created_at','desc')->paginate(30);
        $setting = DB::table('stock_alert_settings')->first();
        $threshold = $setting->threshold ?? 5;
        return view('alerts.index', compact('alerts','threshold'));
    }

    public function updateThreshold(Request $request)
    {
        $request->validate(['threshold' => 'required|integer|min:0|max:10000']);
        $t = (int) $request->threshold;
        DB::table('stock_alert_settings')->updateOrInsert(['id' => 1], ['threshold' => $t, 'updated_at' => now(), 'created_at' => now()]);
        return back()->with('success', 'Seuil mis à jour');
    }

    public function scan(Request $request)
    {
        $setting = DB::table('stock_alert_settings')->first();
        $threshold = $setting->threshold ?? 5;

        $products = Product::where('stock','<',$threshold)->get();
        foreach($products as $p){
            // avoid duplicate alerts for same product in last 24h
            $exists = StockAlert::where('product_id',$p->id)->where('created_at','>=',now()->subDay())->exists();
            if(!$exists){
                StockAlert::create([ 'product_id' => $p->id, 'stock_at' => $p->stock, 'message' => "Stock faible (seuil {$threshold})" ]);
            }
        }
        return back()->with('success', 'Scan terminé — ' . $products->count() . ' produit(s) signalé(s)');
    }

    public function acknowledge(Request $request, StockAlert $alert)
    {
        $alert->acknowledged_by = $request->user()->id;
        $alert->acknowledged_at = now();
        $alert->save();
        return back()->with('success', 'Alerte marquée comme traitée');
    }
}
