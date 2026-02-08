<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
         View::composer('*', function ($view) {
        $cartcount = 0;

        if (Auth::check()) {
            $cartcount = Cart::where('user_id', Auth::id())->sum('quantity');
            $ordercount = Order::where('user_id', Auth::id())->count();
        }

        $view->with('cartcount', $cartcount);
        $view->with('ordercount', $ordercount);
        });

    }
}
