<?php

namespace App\Http\Controllers\Shop;

use Exception;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index(Request $request, $slug)
    {
        $product = new Product();

        $prod = $product->getProductBySlug($slug);

        $data = [
            'product' => $prod,
            'mainProducts' => $product->getProductsRelateds($prod->id_category, 4) // Products relateds
        ];

        return view('template.products.single', $data);
    }

    public function getProductData($id_product)
    {
        $product = new Product();

        try{
            return $product->getProductsById($id_product);
        } catch (Exception $e){
            return $e->getMessage();
        }
    }

    public function allProducts(Request $request)
    {
        $data = [
            'products' => Product::all()
        ];

        return view('template.products.all-products', $data);
    }
}
