<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Product;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function index(Request $request)
    {
        switch ($request->page_slug) {
            case 'warranty-registration':
                $product = new Product();
                $products = $product->getProducts([1, 7, 8, 9]);
                return view('template.pages.warranty-registration', ['products' => $products]);
            case 'where-to-buy':
                $data = [
                    'stores' => json_encode(Store::all())
                ];

                break;
            default:
                $data = [];
                break;
        }

        return view('template.pages.'.$request->page_slug, $data);
    }
}
