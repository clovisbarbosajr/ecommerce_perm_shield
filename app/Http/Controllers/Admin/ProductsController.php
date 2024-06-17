<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Upload;
use App\Models\Product;
use App\Models\Category;
use App\Models\Variation;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Services\PermissionService;
use App\Http\Controllers\Controller;
use App\Models\ProductResource;
use App\Models\ProductSpec;
use App\Models\Resource;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{
    public function index(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_view');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $product = new Product();

        $data = [
            'products' => $product->getProducts()
        ];

        return view('admin.products.index', $data);
    }
    public function newProduct(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_create');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');
        $category = new Category();

        $data = [
            'categories' => $category->getAllCategories()
        ];

        return view('admin.products.new2', $data);
    }
    public function newProductAction(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_create');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $product = new Product();

        $productData = $product->newProduct($request);

        if ($productData) {
            return redirect()->route('admin.products.edit', $productData->id);
        } else {
            return redirect()->back()->withErrors('não foi possível inserir o produto');
        }

    }
    public function editProduct(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $category = new Category();
        $product = new Product();
        $variation = new Variation();

        $data = [
            'categories' => $category->getAllCategories(),
            'productData' => $product->getProductsById($request->id_product),
            'variations' => $variation->getVariations($request->id_product),
            'resources' => Resource::where('id_product', $request->id_product)->get()
        ];

        return view('admin.products.edit', $data);
    }
    public function editProductAction(Request $request, $id)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $product = new Product();
        $product->updateProduct($request, $id);

        return redirect()->back();
    }

    public function makeSlug(Request $request)
    {
        $product = new Product();

        $resp = $product->handleMakeSlug($request->product_name);

        return response()->json($resp);
    }

    public function uploadImages(Request $request)
    {
        try {
            $upload = new Upload();

            $upload->handleUpload($request->file('file'), 'products', $request->product_slug, $request->id_product);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function deleteImage(Request $request)
    {
        $productImage = new ProductImage();
        $productImage->delImage($request->id_image);

        return redirect()->back();
    }

    public function newVariation(Request $request)
    {
        $variation = new Variation();
        $response = $variation->newVariation($request->productId, $request->title);

        // dd($response);

        return response()->json($response);
    }

    public function removeVariation(Request $request)
    {
        $variation = new Variation();

        $variation->removeVariations($request->id_variation);

        return response()->json([
            'error' => false
        ]);
    }

    public function editVariation(Request $request)
    {
        $variation = new Variation();
        $variation->updateTitle($request->title, $request->id_variation);
    }

    public function editOption(Request $request)
    {
        $variation = new Variation();
        $variation->updateOptionTitle($request->title, $request->id_option);
    }

    public function newVariationOption(Request $request)
    {
        try{
            $variation = new Variation();
            $optionId = $variation->createNewVariationOption($request);

            return response()->json([
                'errors' => false,
                'optionId' => $optionId
            ]);
        } catch (Exception $e) {
            return response()->json([
                'errors' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function removeOption(Request $request)
    {
        $variation = new Variation();
        $variation->removeOption($request->optionId);

        return true;
    }

    public function updateValueSpec (Request $request)
    {
        if ($request->spec_id == 'null') {
            $spec = ProductSpec::create([
                'id_product' => $request->id_product,
                'value' => $request->value
            ]);

            return $spec;
        }

        $spec = ProductSpec::find($request->spec_id);

        if (!$spec) return false;

        $spec->value = $request->value;
        $spec->save();

        return $spec;
    }

    public function updateKeySpec(Request $request)
    {

        if ($request->spec_id == 'null') {
            $spec = ProductSpec::create([
                'id_product' => $request->id_product,
                'key' => $request->value
            ]);

            return $spec;
        }

        $spec = ProductSpec::find($request->spec_id);

        if (!$spec) return false;

        $spec->key = $request->value;
        $spec->save();

        return $spec;
    }

    public function deleteSpec(Request $request)
    {

        $spec = ProductSpec::find($request->spec_id);

        if (!$spec) return false;

        return $spec->delete();
    }

    public function updateResource(Request $request)
    {
        $resource = ProductResource::find($request->resource_id);

        if (!$resource) return false;

        $resource->title = $request->title;
        $resource->save();

        return true;
    }

    public function removeResource(Request $request)
    {
        $resource = ProductResource::find($request->resource_id);

        if (!$resource) return false;
        $resource->delete();

        return true;
    }

    public function addResource(Request $request)
    {
        $data = $request->only(['id_product', 'title']);

        $upload = new Upload();

        $upload = new Upload();
// dd($request->file('file'));
        //  $file = $upload->handleUpload($request->file('file'), 'resources', $request->product_id);

        $file = Storage::disk('public')->put('upload_resources', $request->file('file'), 'public');

        $data['file'] = $file;
        $data['uploaded_file'] = true;

        ProductResource::create($data);

        return redirect()->back()->with('success', 'The resource has been addeded!');
    }
}

