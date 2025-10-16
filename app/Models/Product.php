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
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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
        if (isset($productData->is_archived)) {
            $product->is_archived = $productData->is_archived;
        }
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

    public function getProducts($id_category = null, $includeArchived = false, $limit = null)
    {
        $query = $this::where('is_deleted', false);
        if (!$includeArchived) {
            $query = $query->where('is_archived', false);
        }
        if ($id_category !== null) {
            if (is_array($id_category)) {
                $query = $query->whereIn('id_category', $id_category);
            } else {
                $query = $query->where('id_category', $id_category);
            }
        }
        
        if ($limit !== null) {
            $query = $query->limit($limit);
        }
        $products = $query->get();

        for ($q=0;$q<count($products);$q++) {
            $products[$q]->images = $this->getProductImages($products[$q]->id);
        }
        return $products;
    }

    public function getProductBySlug($slug, $includeArchived = false)
    {
        $variation = new Variation();
        $query = $this::where('product_slug', $slug)->where('is_deleted', false);
        if (!$includeArchived) {
            $query = $query->where('is_archived', false);
        }
        $product = $query->first();
        if ($product) {
            $product->images = $this->getProductImages($product->id);
            $product->variations = $variation->getVariations($product->id);
        }
        return $product;
    }

    public function getProductsById($id_product, $includeArchived = false, $allowDeleted = false)
    {
        $query = $this::where('id', $id_product);
        if (!$allowDeleted) {
            $query = $query->where('is_deleted', false);
        }
        if (!$includeArchived) {
            $query = $query->where('is_archived', false);
        }
        $product = $query->first();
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

    public function warranties(): BelongsToMany
    {
        return $this->belongsToMany(WarrantyCoverage::class, 'warranty_products', 'product_id', 'warranty_coverage_id')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }

    // Soft delete
    public function softDelete($id)
    {
        $product = $this::find($id);
        if ($product) {
            $product->is_deleted = true;
            $product->save();
            return true;
        }
        return false;
    }

    // Arquivar
    public function archive($id)
    {
        $product = $this::find($id);
        if ($product) {
            $product->is_archived = true;
            $product->save();
            return true;
        }
        return false;
    }

    // Desarquivar
    public function unarchive($id)
    {
        $product = $this::find($id);
        if ($product) {
            $product->is_archived = false;
            $product->save();
            return true;
        }
        return false;
    }
}
