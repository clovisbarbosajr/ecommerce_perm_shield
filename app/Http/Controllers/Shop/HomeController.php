<?php

namespace App\Http\Controllers\Shop;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {

        if ($request->product_slug && !in_array($request->product_slug, ['produto', 'pages'])) {

            $product = Product::where('product_slug', $request->product_slug)->first();

            if ($product) {
                $data = [
                    'product' => $product,
                    'mainProducts' => $product->getProductsRelateds($product->id_category, 4) // Products relateds
                ];

                return view('template.products.single', $data);
            }
        }

        if ($request->product_slug === 'produto') {
            $productController = new ProductController();

            return $productController->allProducts($request);
        }

        $product = new Product();
        $data = [
            'products' => $product::inRandomOrder()->limit(10)->get()
        ];

        return view('template.home', $data);
    }
}
