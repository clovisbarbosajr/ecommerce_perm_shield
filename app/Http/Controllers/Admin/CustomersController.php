<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomersController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.customers.index');
    }
    public function viewCustomer(Request $request)
    {
        return view('admin.customers.view');
    }

}
