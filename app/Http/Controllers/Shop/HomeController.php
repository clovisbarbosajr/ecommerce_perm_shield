<?php

namespace App\Http\Controllers\Shop;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\TestsController;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {

        if ($request->product_slug && !in_array($request->product_slug, ['produto', 'pages'])) {

            $category = Category::with('childs')->where('slug', 'luxury-pinyl-planks')->first();

            if ($category) {
                $ids = $category->childs->map(function ($child) {
                    return $child->id;
                });

                $ids->add($category->id);
            }

            $product = Product::where('product_slug', $request->product_slug)
            ->whereIn('id_category', $ids->toArray())
            ->first();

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

        $builder = Product::query();

        $category = Category::with('childs')->where('category_slug', 'luxury-pinyl-planks')->first();

        $ids = $category->childs->map(function ($child) {
            return $child->id;
        });

        $ids->add($category->id);

        $data = [
            'products' => $builder->get()
        ];

        return view('template.home', $data);
    }
}
