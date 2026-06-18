<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $date   = $request->input('date', now()->toDateString());
        $filter = $request->input('filter', 'all'); // all | products | services

        $products = collect();
        $services = collect();

        if ($filter === 'all' || $filter === 'products') {
            $products = DB::table('product_sale as ps')
                ->join('sales as s', 's.id', '=', 'ps.sale_id')
                ->join('products as p', 'p.id', '=', 'ps.product_id')
                ->whereDate('s.created_at', $date)
                ->where('s.status', 'active')
                ->select(
                    'p.nom as nom',
                    DB::raw('SUM(ps.quantite) as total_qty'),
                    DB::raw('ps.prix as prix_unitaire'),
                    DB::raw('SUM(ps.quantite * ps.prix) as sous_total')
                )
                ->groupBy('p.id', 'p.nom', 'ps.prix')
                ->orderBy('p.nom')
                ->get();
        }

        if ($filter === 'all' || $filter === 'services') {
            $services = DB::table('service_sale as ss')
                ->join('sales as s', 's.id', '=', 'ss.sale_id')
                ->join('services as sv', 'sv.id', '=', 'ss.service_id')
                ->whereDate('s.created_at', $date)
                ->where('s.status', 'active')
                ->select(
                    'sv.nom as nom',
                    DB::raw('COUNT(ss.id) as total_qty'),
                    DB::raw('ss.price as prix_unitaire'),
                    DB::raw('SUM(ss.price) as sous_total')
                )
                ->groupBy('sv.id', 'sv.nom', 'ss.price')
                ->orderBy('sv.nom')
                ->get();
        }

        $totalProduits  = $products->sum('sous_total');
        $totalServices  = $services->sum('sous_total');
        $totalGeneral   = $totalProduits + $totalServices;

        return view('sales.report', compact(
            'products',
            'services',
            'totalProduits',
            'totalServices',
            'totalGeneral',
            'date',
            'filter'
        ));
    }
}
