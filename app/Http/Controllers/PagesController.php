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
                $product = new \App\Models\Product();
                $products = $product->getProducts();
                return view('template.pages.home', ['products' => $products]);
                break;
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
