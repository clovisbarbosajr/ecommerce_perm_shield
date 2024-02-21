<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function index(Request $request)
    {
        $category = new Category();
        $data = [
            'categories' => Category::where('category_id_parent', null)->get()
        ];

        return view('admin.categories.index', $data);
    }
    public function newCategory(Request $request)
    {
        $data = [
            'categories' => Category::where('category_id_parent', null)->get()
        ];

        return view('admin.categories.new', $data);
    }
    public function newCategoryAction(Request $request)
    {
        $category = new Category();

        $categoryData = $category->createCategroy($request);

        return redirect()->route('admin.categories.edit', $categoryData->id);
    }
    public function editCategory(Request $request)
    {
        $category = new Category();

        $data = [
            'categoryData' => $category::find($request->id_category),
            'categories' => Category::where('category_id_parent', null)->get()
        ];

        return view('admin.categories.edit', $data);
    }
    public function editCategoryAction(Request $request)
    {
        $category = new Category();
        $category->editCategory($request);

        return redirect()->back();
    }
    public function deleteCategory(Request $request)
    {
        echo 'delete category';
    }

    public function makeSlug(Request $request)
    {
        $category = new Category();

        $resp = $category->makeSlug($request->title);

        return response()->json($resp);
    }
}
