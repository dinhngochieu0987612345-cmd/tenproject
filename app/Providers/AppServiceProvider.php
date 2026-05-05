<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        Schema::defaultStringLength(191);
        view()->composer('*', function($view){
            $loai_sp = \App\Models\ProductType::all();
            $data = ['loai_sp' => $loai_sp];
            
            if(session('cart')){
                $oldCart = session('cart');
                $cart = new \App\Cart($oldCart);
                $data = array_merge($data, [
                    'cart' => session('cart'), 
                    'product_cart' => $cart->items, 
                    'totalPrice' => $cart->totalPrice, 
                    'totalQty' => $cart->totalQty
                ]);
            }
            $view->with($data);
        });
    }
}
