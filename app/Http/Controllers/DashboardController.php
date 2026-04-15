<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // Sales totals
        $todayTotal = 0;
        $yesterdayTotal = 0;
        if (Schema::hasTable('sales')) {
            $todayTotal = (float) DB::table('sales')->whereDate('created_at', $today)->sum('total');
            $yesterdayTotal = (float) DB::table('sales')->whereDate('created_at', $yesterday)->sum('total');
        }

        // Products sold count today (from product_sale if exists)
        $productsCount = 0;
        if (Schema::hasTable('product_sale') && Schema::hasTable('sales')) {
            $productsCount = (int) DB::table('product_sale')
                ->join('sales', 'product_sale.sale_id', '=', 'sales.id')
                ->whereDate('sales.created_at', $today)
                ->sum('quantite');
        }

        // Services sold today: prefer service_sale pivot, else appointment_service+appointments
        $servicesCount = 0;
        if (Schema::hasTable('service_sale') && Schema::hasTable('sales')) {
            $servicesCount = (int) DB::table('service_sale')
                ->join('sales', 'service_sale.sale_id', '=', 'sales.id')
                ->whereDate('sales.created_at', $today)
                ->count();
        } elseif (Schema::hasTable('appointment_service') && Schema::hasTable('appointments')) {
            $servicesCount = (int) DB::table('appointment_service')
                ->join('appointments', 'appointment_service.appointment_id', '=', 'appointments.id')
                ->whereDate('appointments.date', $today)
                ->count();
        }

        // Sales list with simple filters
        $query = DB::table('sales');
        if (Schema::hasTable('sales')) {
            $query->whereDate('created_at', $today);

            if ($request->filled('payment_method')) {
                $query->where('mode_paiement', $request->input('payment_method'));
            }
            if ($request->filled('min')) { $query->where('total', '>=', floatval($request->input('min'))); }
            if ($request->filled('max')) { $query->where('total', '<=', floatval($request->input('max'))); }
            $sort = $request->input('sort', 'created_at_desc');
            if ($sort === 'amount_asc') { $query->orderBy('total', 'asc'); }
            elseif ($sort === 'amount_desc') { $query->orderBy('total', 'desc'); }
            else { $query->orderBy('created_at', 'desc'); }
            $sales = $query->get();
        } else {
            $sales = collect([]);
        }

        // Low stock products (threshold 5)
        $lowStock = collect([]);
        if (Schema::hasTable('products')) {
            $lowStock = Product::whereNotNull('stock')->where('stock', '<=', 5)->orderBy('stock', 'asc')->get();
        }

        // Chart data for last 7 days
        $days = 7;
        $chartLabels = [];
        $chartData = [];
        if (Schema::hasTable('sales')) {
            for ($i = $days - 1; $i >= 0; $i--) {
                $d = Carbon::today()->subDays($i);
                $chartLabels[] = $d->format('d/m');
                $chartData[] = (float) DB::table('sales')->whereDate('created_at', $d)->sum('total');
            }
        }

        return view('dashboard', compact(
            'todayTotal', 'yesterdayTotal', 'productsCount', 'servicesCount', 'sales', 'lowStock', 'chartLabels', 'chartData'
        ));
    }

    /**
     * Render the preview blade using the existing controller.
     */
    public function preview()
    {
        return view('dashboard_preview');
    }
}
