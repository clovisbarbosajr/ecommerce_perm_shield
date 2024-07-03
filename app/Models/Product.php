<?php

namespace App\Models;

use App\Models\Variation;
use Illuminate\Support\Str;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Product extends Model
{
    protected $fillable = [
        'id_category',
        'product_title',
        'product_slug',
        'short_description',
        'long_description',
        'price_old',
        'price',
        'width',
        'height',
        'diameter',
        'weight',
        'allow_order'
    ];

    protected $with = ['images'];

    public function newProduct($data)
    {
        return $this::create([
            'id_category' => $data->category,
            'product_title' => $data->product_name,
            'product_slug' => $data->slug,
            'short_description' => $data->description,
            'long_description' => $data->description,
            'price_old' => $data->price,
            'price' => $data->price,
            'width' => $data->width,
            'height' => $data->height,
            'diameter' => 0,
            'weight' => $data->weight,
            'allow_order' => $data->allow_order
        ]);
    }
    public function updateProduct($productData, $id)
    {
        $product = $this::find($id);
        $product->id_category = $productData->id_category;
        $product->product_title = $productData->product_name;
        $product->long_description = $productData->description;
        $product->price = $productData->price;
        // $product->width = $productData->width;
        // $product->height = $productData->height;
        // $product->diameter = $productData->length;
        // $product->weight = $productData->weight;
        $product->allow_order = $productData->allow_order;
        $product->save();

        return true;
    }
    public function handleMakeSlug($product_name)
    {
        $slug = Str::slug($product_name);

        $n = 1;

        if (count($this->getBySlug($slug)) > 0) {
            $slug = $slug.'-'.rand(1, 500);
        }

        return $slug;
    }
    private function getBySlug($slug){
        return $this::where('product_slug', $slug)
            ->get();
    }

    public function getProducts($id_category = null)
    {
        if ($id_category == null) {
            $products = $this::all();
        } elseif ($id_category > 0) {
            $products = $this::where('id_category', $id_category)
                ->get();
        }

        for ($q=0;$q<count($products);$q++) {
            $products[$q]->images = $this->getProductImages($products[$q]->id);
        }

        return $products;
    }

    public function getProductBySlug($slug)
    {
        $variation = new Variation();

        $product = $this::where('product_slug', $slug)
            ->first();
        $product->images = $this->getProductImages($product->id);
        $product->variations = $variation->getVariations($product->id);

        return $product;

    }

    public function getProductsById($id_product)
    {
        $variation = new Variation();

        $product = $this::find($id_product);
        // $product->images = $this->getProductImages($product->id);

        return $product;
    }

    public function getProductsRelateds($id_category, $limit = null)
    {
        $product = $this::where('id_category', $id_category)
            ->limit($limit)
            ->inRandomOrder()
            ->get();

        for ($q=0;$q<count($product);$q++) {
            $product[$q]->images = $this->getProductImages($product[$q]->id);
        }

        return $product;
    }

    private function getProductImages($id_product)
    {
        return DB::table('product_images')
            ->where('id_product', $id_product)
            ->get();
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'id_product', 'id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_category', 'id');
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class, 'id_product', 'id');
    }

    public function specifications(): HasMany
    {
        return $this->hasMany(ProductSpec::class, 'id_product', 'id');
    }
    public function resources(): HasMany
    {
        return $this->hasMany(ProductResource::class, 'id_product', 'id');
    }

    public function myRating(): HasOne
    {
        return $this->hasOne(ProductRating::class, 'id_product', 'id')->where('id_customer', Auth::user()->id);
    }
    public function ratings(): HasMany
    {
        return $this->hasMany(ProductRating::class, 'id_product', 'id');
    }
}
