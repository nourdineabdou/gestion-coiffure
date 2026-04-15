<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Product;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // partager les produits en stock bas (stock < seuil configurable) avec toutes les vues
        View::composer('*', function($view){
            try{
                $threshold = 5;
                if (\Schema::hasTable('stock_alert_settings')) {
                    $row = DB::table('stock_alert_settings')->first();
                    if ($row && isset($row->threshold)) $threshold = (int) $row->threshold;
                }
                $low = Product::where('stock','<',$threshold)->orderBy('stock','asc')->take(10)->get();
            } catch (\Throwable $e) {
                $low = collect();
            }
            $view->with('lowStockProducts', $low);
        });
    }
}
