<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer('*', function ($view) {
            static $cachedSettings = null;

            if ($cachedSettings === null) {
                try {
                    $cachedSettings = Schema::hasTable('settings') ? Setting::allMap() : [];
                } catch (\Throwable) {
                    $cachedSettings = [];
                }
            }

            $view->with('siteSettings', $cachedSettings);
            $view->with('currencySymbol', $cachedSettings['currency_symbol'] ?? '$');
        });

        View::composer(['layouts.store', 'store.*', 'account.*', 'auth.*', 'components.*'], function ($view) {
            try {
                $navCategories = Schema::hasTable('categories')
                    ? Category::where('is_active', true)->orderBy('sort_order')->orderBy('name')->take(6)->get()
                    : collect();

                $cartService = app(CartService::class);
                $cart = Schema::hasTable('carts') ? $cartService->getCart(false) : null;
                $cartCount = $cart ? $cart->totalItems() : 0;

                $wishlistCount = 0;
                $wishlistProductIds = [];
                if (Auth::check() && Schema::hasTable('wishlists')) {
                    $wishlist = Auth::user()->wishlist()->with('items')->first();
                    if ($wishlist) {
                        $wishlistCount = $wishlist->items->count();
                        $wishlistProductIds = $wishlist->items->pluck('product_id')->all();
                    }
                }

                $view->with(compact('navCategories', 'cartCount', 'wishlistCount', 'wishlistProductIds'));
            } catch (\Throwable) {
                $view->with([
                    'navCategories' => collect(),
                    'cartCount' => 0,
                    'wishlistCount' => 0,
                    'wishlistProductIds' => [],
                ]);
            }
        });
    }
}
