<?php

namespace App\Http\Controllers\shop;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;

class CategoriesController extends Controller
{
    public function index(Request $request)
    {
        // $request->validate([
        //     'slug' => ['required']
        // ]);

        $category = new Category();
        $product = new Product();

        $category_data = $category->getBySlug($request->slug);

        $data = [
            'products' => $product->getProducts($category_data->id)
        ];

        return view('template.categories.luxury-pinyl-planks', $data);

    }

    public function getCategories()
    {
        $category = new Category();

        return response()->json($category->getAllCategories());
    }
}
