<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    protected $fillable = [
        'category_image',
        'category_title',
        'category_slug',
        'category_id_parent'
    ];

    protected $with = ['childs'];

    public static function getFormatted()
    {
        return self::where('category_id_parent', null)->get();
    }

    public function getAllCategories()
    {
        return $this::all();
    }

    public function getBySlug($slug)
    {
        return $this::where('category_slug', $slug)
            ->first();
    }

    private function getBySlug2($slug)
    {
        return $this::where('category_slug', $slug)
            ->get();
    }

    public function editCategory($data)
    {
        $category = $this::find($data->id_category);
        $category->category_title = $data->category_title;
        $category->category_id_parent = $data->category_id_parent;
        $category->save();

        return true;
    }

    public function makeSlug($title)
    {
        $slug = Str::slug($title);

        if (count($this->getBySlug2($slug)) > 0) {
            $slug = $slug.'-'.rand(1, 500);
        }

        return $slug;
    }

    public function createCategroy($data)
    {
        return $this::create([
            'category_id_parent' => $data->category_id_parent,
            'category_image' => 'a',
            'category_title' => $data->category_title,
            'category_slug' => $data->category_slug
        ]);
    }

    /**
     * Get all of the childs for the Category
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function childs(): HasMany
    {
        return $this->hasMany(Category::class, 'category_id_parent');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id_parent');
    }

    /**
     * Get all of the products for the Category
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'id_category');
    }
}
