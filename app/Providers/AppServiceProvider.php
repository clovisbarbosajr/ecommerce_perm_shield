<?php

namespace App\Providers;

use App\Models\CartM;
use App\Models\Category;
use App\Models\ProductAttr;
use Gloudemans\Shoppingcart\Cart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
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
        $cart = new CartM();
// dd($cart->getCart());
        Schema::defaultStringLength(99999999999999);

        View::share('globalCategories', Category::where('category_id_parent', null)->get());
        View::share('globalproductAttr', ProductAttr::all());
        // View::share('cartUrl', );
    }
}
