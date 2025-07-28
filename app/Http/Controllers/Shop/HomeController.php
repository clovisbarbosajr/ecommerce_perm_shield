<?php

namespace App\Http\Controllers\Shop;

use App\Models\Product;
use App\Models\Category;
use App\Models\Slider;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\TestsController;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {

        $productModel = new Product();
        if ($request->product_slug && !in_array($request->product_slug, ['produto', 'pages'])) {
            $product = $productModel->getProductBySlug($request->product_slug);
            if ($product) {
                $data = [
                    'product' => $product,
                    'mainProducts' => $productModel->getProductsRelateds($product->id_category, 4)
                ];
                return view('template.products.single', $data);
            }
        }

        if ($request->product_slug === 'produto') {
            $productController = new ProductController();

            return $productController->allProducts($request);
        } else if ($request->product_slug === 'carrinho') {
            $cartController = new CartController();

            return $cartController->index($request);
        } else if ($request->product_slug === 'email-test') {
            $emailTest = new TestsController();

            return $emailTest->emailTest();
        } else if ($request->product_slug === 'area-cliente') {
            $areaCliente = new CustomerController();

            return $areaCliente->index();
        }

        $products = $productModel->getProducts(null, false, 10);
        $sliders = Slider::orderBy('position')->get();

        $data = [
            'products' => $products,
            'sliders' => $sliders
        ];

        return view('template.home', $data);
    }
}
