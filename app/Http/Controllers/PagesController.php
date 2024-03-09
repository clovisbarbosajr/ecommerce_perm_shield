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
                $data = [
                    'products' => Product::where('id_category', 7)->orWhere('id_category', 8)->orWhere('id_category', 9)->get()
                ];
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
