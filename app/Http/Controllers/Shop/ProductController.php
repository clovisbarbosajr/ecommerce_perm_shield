<?php

namespace App\Http\Controllers\Shop;

use Exception;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ProductAttr;
use App\Models\ProductAttrOption;
use App\Models\ProductVariation;
use App\Models\ProductVariationOption;
use Gloudemans\Shoppingcart\Facades\Cart;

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
        // dd(Cart::content()['027c91341fd5cf4d2579b49c4b6a90da']);
        return view('template.products.single', $data);
    }

    public function getProductData($id_product)
    {
        $product = new Product();

        try {
            return $product->getProductsById($id_product);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function allProducts(Request $request)
    {
        $filters = $request->query();
        $category = null;
        $catIds = [];

        if (isset($filters['category'])) {
            $category = Category::where('category_slug', $filters['category'])->first();

            $catIds[] = $category->id;

            if (count($category->childs) > 0) {
                foreach ($category->childs as $childs) {
                    $catIds[] = $childs->id;
                }
            }
        }

        // unset($filters['category']);

        $products = ($category != null && count($category->childs) > 0)? Product::whereIn('id_category', $catIds)->get():[];
        $p = [];
        $variations = [];
        $variationsIds = [];
        $options = [];

        foreach ($products as $product) {
            $p[] = $product;
        }

        $product = $p;

        if (!empty($filters)) {

            foreach ($filters as $filter => $value) {

                $variat = ProductVariation::where('variation_title', $filter)->get();

                foreach ($variat as $varia) {
                    $variations[] = $varia->id;
                }

                $options[] = ProductVariationOption::whereIn('id_variation', $variations)->where('variation_option_title', $value)->get();
            }

            foreach ($options as $option) {

                foreach ($option as $opt) {

                    $variationsIds[] = $opt;

                }
            }

            foreach ($variationsIds as $variationId) {

                $products[] = $variationId->variation->product;
            }


            $products = (is_array($products)) ? $products : $products->toArray();
        }

        $p = [];

        foreach ($products as $product) {
            $p[] = Product::find($product['id']);
        }

        $products = $p;

        $data = [
            'products' => (!empty($filters) || $category != null) ? $products : Product::all()
        ];

        return view('template.products.all-products', $data);
    }
}
