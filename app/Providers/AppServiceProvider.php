<?php

namespace App\Providers;

use App\Models\CartM;
use App\Models\Category;
use App\Models\ProductAttr;
use Gloudemans\Shoppingcart\Cart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Blade;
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
        Schema::defaultStringLength(1000);

        View::share('globalCategories', Category::where('category_id_parent', null)->get());
        View::share('globalproductAttr', ProductAttr::all());
        // View::share('cartUrl', );

        // Garante que o APP_URL seja configurado corretamente para filas
        if (app()->runningInConsole() || app()->bound('queue.worker')) {
            // Configura a URL base para contextos de fila
            if (!config('app.url')) {
                config(['app.url' => env('APP_URL', 'http://127.0.0.1:8000')]);
            }
        }

        // Registra a função asset_url globalmente
        if (!function_exists('asset_url')) {
            function asset_url($path)
            {
                // Remove barra inicial se existir
                $path = ltrim($path, '/');

                // Obtém a URL base da aplicação
                $baseUrl = config('app.url');

                // Garante que a URL base não termine com barra
                $baseUrl = rtrim($baseUrl, '/');

                return $baseUrl . '/' . $path;
            }
        }

        // Registra um helper blade para assets
        Blade::directive('asset_url', function ($expression) {
            return "<?php echo asset_url($expression); ?>";
        });
    }
}
