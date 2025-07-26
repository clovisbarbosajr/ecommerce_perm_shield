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

        // Server-side query with status and name filter
        $status = $request->query('status', 'published');
        $query = Product::where('is_deleted', false)
                         ->when($status === 'archived', fn($q) => $q->where('is_archived', true), fn($q) => $q->where('is_archived', false));
        // Filter by product name
        if ($request->filled('name')) {
            $query->where('product_title', 'like', '%'.$request->query('name').'%');
        }
        // Paginate and preserve filters
        $products = $query->orderBy('id', 'desc')
                          ->paginate(10)
                          ->appends($request->only(['status','name']));
        // Counts for tabs
        $archivedCount = Product::where('is_deleted', false)->where('is_archived', true)->count();
        $publishedCount = Product::where('is_deleted', false)->where('is_archived', false)->count();
        return view('admin.products.index', [
            'products' => $products,
            'archivedCount' => $archivedCount,
            'publishedCount' => $publishedCount,
            'status' => $status
        ]);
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

        $productData = $product->getProductsById($request->id_product, true);
        if (!$productData) {
            return redirect()->route('admin.products.index')->withErrors('Product not found or has been deleted.');
        }

        $data = [
            'categories' => $category->getAllCategories(),
            'productData' => $productData,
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
        // Salvar status de arquivado
        $request['is_archived'] = ($request->status === 'archived') ? 1 : 0;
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

    // Excluir (soft delete)
    public function softDeleteProduct(Request $request, $id)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_edit');
        if (!$hasPermission) return redirect()->back()->withErrors('Você não tem permissão para isso.');
        $product = new Product();
        $product->softDelete($id);
        return redirect()->back()->with('success', 'Produto excluído com sucesso!');
    }

    // Arquivar
    public function archiveProduct(Request $request, $id)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_edit');
        if (!$hasPermission) return redirect()->back()->withErrors('Você não tem permissão para isso.');
        $product = new Product();
        $product->archive($id);
        return redirect()->back()->with('success', 'Produto arquivado com sucesso!');
    }

    // Desarquivar
    public function unarchiveProduct(Request $request, $id)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_edit');
        if (!$hasPermission) return redirect()->back()->withErrors('Você não tem permissão para isso.');
        $product = new Product();
        $product->unarchive($id);
        return redirect()->back()->with('success', 'Produto desarquivado com sucesso!');
    }
}

