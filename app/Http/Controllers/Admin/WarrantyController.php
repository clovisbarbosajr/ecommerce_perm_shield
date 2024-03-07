<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WarrantyCoverage;
use Illuminate\Http\Request;

class WarrantyController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'warranties' => WarrantyCoverage::orderBy('id', 'desc')->get()
        ];

        return view('admin.warranty.index', $data);
    }

    public function view(Request $request)
    {

        $data = [
            'warranty' => WarrantyCoverage::find($request->warranty_id)
        ];

        return view('admin.warranty.view', $data);
    }

    public function issueCertificate(Request $request)
    {

        dd('emitir certificado');

    }
}
