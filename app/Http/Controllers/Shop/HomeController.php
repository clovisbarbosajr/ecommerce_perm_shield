<?php

namespace App\Http\Controllers\Shop;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $product = new Product();
        $data = [
            'products' => $product::inRandomOrder()->limit(10)->get()
        ];

        return view('template.home', $data);
    }
}
