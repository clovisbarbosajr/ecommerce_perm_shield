<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('admin.sales.index');
        return view('admin.dashboard');
    }
}
