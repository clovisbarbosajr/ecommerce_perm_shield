<?php

namespace App\Http\Controllers\Shop;

use Exception;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductAttr;
use Illuminate\Http\Request;
use App\Models\ProductVariation;
use App\Models\ProductAttrOption;
use App\Http\Controllers\Controller;
use App\Models\ProductVariationOption;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Database\Eloquent\Builder;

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

        $builder = Product::query();

        if ($category != null && count($category->childs) > 0) {
            $builder->whereIn('id_category', $catIds);
        }

        $this->addFilters($builder, $filters);


        $data = [
            'products' => $builder->get()
        ];

        return view('template.products.all-products', $data);
    }

    private function addFilters(Builder $builder, ?array $filters)
    {
        if (empty($filters)) {
            return;
        }


        foreach ($filters as $filter => $value) {

            $builder->whereHas('variations', function ($query) use ($filter, $value){
                $query->where('variation_title', $filter)
                ->whereHas('options', function ($variationQuery) use ($value){
                    $variationQuery->where('variation_option_title', $value);
                });
            });
        }

    }
}
