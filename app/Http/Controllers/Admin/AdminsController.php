<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminsController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'admins' => User::where('email', '!=','alison@bckcode.com.br')->get()
        ];

        return view('admin.admins.index', $data);
    }

    public function create(Request $request)
    {

    }

    public function delete (Request $request)
    {
        User::find($request->admin_id)->delete();
        return redirect()->back()->withErrors('The administrator has been successfully deleted!');
    }
}
