<?php

namespace App\Http\Controllers\Shop;

use Exception;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductAttr;
use Illuminate\Support\Str;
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

        $builder = Product::query();

        if (!empty($filters['category'])) {
            $slug = Str::slug($filters['category']);
            
            $category = Category::with('childs')->where('category_slug', $slug)->first();

            if ($category) {
                $ids = $category->childs->map(function ($child) {
                    return $child->id;
                });

                $ids->add($category->id);

                $builder->whereIn('id_category', $ids->toArray());
            }
        }

        unset($filters['category']);

        $this->addFilters($builder, $filters);

        $sql = Str::replaceArray('?', $builder->getBindings(), $builder->toSql());
        // dd($sql);

        // dd($builder->toSql());

        $data = [
            'products' => $builder->get()
        ];

        return view('template.products.all-products', $data);
    }

    private function addFilters(Builder $builder, ?array $filters)
    {
        $term = null;

        if (empty($filters)) {
            return;
        }

        if (isset($filters['term'])) {
            $term = $filters['term'];
            unset($filters['term']);
        }

        $builder->when($term != null, function ($query) use ($term) {
            $query->where('product_title', 'LIKE', '%'.$term.'%');
        });

        foreach ($filters as $filter => $value) {
            $builder->whereHas('variations', function ($query) use ($filter, $value) {
                $query->where('variation_title', $filter)
                    ->whereHas('options', function ($variationQuery) use ($value) {
                        $variationQuery->where('variation_option_title', $value);
                    });
            });
        }
    }
}
