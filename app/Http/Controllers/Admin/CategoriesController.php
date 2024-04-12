<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Services\PermissionService;
use App\Http\Controllers\Controller;

class CategoriesController extends Controller
{
    public function index(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('categories_view');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $category = new Category();
        $data = [
            'categories' => Category::where('category_id_parent', null)->get()
        ];

        return view('admin.categories.index', $data);
    }
    public function newCategory(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('categories_create');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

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
        $hasPermission = PermissionService::checkHasPermission('categories_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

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
        $hasPermission = PermissionService::checkHasPermission('categories_delete');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $category = Category::find($request->id_category);

        if ($category) $category->delete();

        return redirect()->back()->withSuccess('Category removed successfully!');
    }

    public function makeSlug(Request $request)
    {
        $category = new Category();

        $resp = $category->makeSlug($request->title);

        return response()->json($resp);
    }
}
