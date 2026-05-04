<?php

namespace App\Providers;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('eccom.layout.navbar', function ($view) {
            $nav_cart_count = 0;
            $nav_total_amount = 0;
            $nav_cart_items = [];

            if (Auth::check()) {
                $nav_cart_items = Cart::where('user_id', Auth::id())->with('product.images')->get();
                $nav_cart_count = $nav_cart_items->count();
                foreach ($nav_cart_items as $item) {
                    $nav_total_amount += $item->product->sale * $item->count;
                }
            }

            $view->with([
                'nav_cart_items' => $nav_cart_items,
                'nav_cart_count' => $nav_cart_count,
                'nav_total_amount' => $nav_total_amount,
            ]);
        });
    }
}
