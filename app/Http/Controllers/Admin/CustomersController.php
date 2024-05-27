<?php

namespace App\Http\Controllers\Admin;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class CustomersController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'customers' => Customer::where('id', '>', 0)->orderBy('id', 'desc')->get()
        ];

        return view('admin.customers.index', $data);
    }
    public function viewCustomer(Request $request)
    {
        $data = [
            'customerData' => Customer::find($request->id_customer)
        ];

        return view('admin.customers.view', $data);
    }

    public function updatePassword (Request $request)
    {
        $request->validate([
            'password' => ['required', 'confirmed', 'min:8']
        ]);

        $customer = Customer::find($request->id_customer);

        if ($customer) {
            $customer->password = Hash::make($request->password);
            $customer->save();

            return redirect()->back()->withSuccess('Success.');
        }

        return redirect()->back()->withErrors('Failed.');

    }

}
