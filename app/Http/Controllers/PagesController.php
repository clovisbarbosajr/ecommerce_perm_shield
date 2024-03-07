<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function index(Request $request)
    {
        switch ($request->page_slug) {
            case 'warranty-registration':
                $data = [
                    'products' => Product::all()
                ];
                break;
            default:
                $data = [];
                break;
        }

        return view('template.pages.'.$request->page_slug, $data);
    }
}
