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

        if (isset($filters['category'])) {
            $category = Category::where('category_slug', $filters['category'])->first();
        }

        unset($filters['category']);

        $products = [];

        foreach ($filters as $key => $value) {
            // id_variation = attr_option->id
            // variation_option_title = $value

            // pega o registro do attr pelo titulo
            $attr = ProductAttr::where('title', 'LIKE', '%' . $key . '%')->first();

            // pega o registro do attr_option pelo titulo do attr
            $attr_option = ProductAttrOption::where('attr_id', $attr->id)->where('title', 'LIKE', '%' . $value . '%')->first();

            // Pega todos product_variation_option pelo id do attr_option
            $product_variation_option = ProductVariationOption::where('id_variation', $attr_option->id)->where('variation_option_title', 'LIKE', '%' . $value . '%')->first();
            if ($product_variation_option) {
                $product_variation = ProductVariation::find($product_variation_option->id);

                $product = Product::find($product_variation->id_product);

                $products[] = $product;
            }
        }

        if ($category != null) {
            $products = array_filter($products, function ($product) use($category) {

                if ($product->id_category != $category->id) {
                    return false;
                }

                return true;
            });
        }

        $data = [
            'products' => (!empty($filters) || $category != null) ? array_unique($products) : Product::all()
        ];

        return view('template.products.all-products', $data);
    }
}
