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
        // Monta query com filtros
        $query = Customer::where('id', '>', 0)->orderBy('id', 'desc');

        // Filtro por ID
        if ($request->filled('id')) {
            $query->where('id', $request->query('id'));
        }

        // Filtro por nome do cliente
        if ($request->filled('customer')) {
            $query->where('customer_name', 'like', '%'.$request->query('customer').'%');
        }

        // Filtro por email
        if ($request->filled('email')) {
            $query->where('email', 'like', '%'.$request->query('email').'%');
        }

        // Pagina mantendo filtros
        $customers = $query->paginate(10)->appends($request->only(['id', 'customer', 'email']));

        return view('admin.customers.index', ['customers' => $customers]);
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
