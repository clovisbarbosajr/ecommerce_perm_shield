<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'category_image',
        'category_title',
        'category_slug'
    ];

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
            'category_image' => 'a',
            'category_title' => $data->category_title,
            'category_slug' => $data->category_slug
        ]);
    }
}
