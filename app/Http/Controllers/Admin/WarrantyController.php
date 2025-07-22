<?php

namespace App\Http\Controllers\Admin;

use App\Mail\MailWarranty;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\WarrantyCoverage;
use App\Models\Product;
use App\Models\Category;
use App\Services\PermissionService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class WarrantyController extends Controller
{
    public function index(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('warranty_view');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = [
            'warranties' => WarrantyCoverage::orderBy('id', 'desc')->get()
        ];

        return view('admin.warranty.index', $data);
    }

    public function view(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('warranty_view');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = [
            'warranty' => WarrantyCoverage::find($request->warranty_id)
        ];

        return view('admin.warranty.view', $data);
    }

    public function issueCertificate(Request $request)
    {

        $warranty = WarrantyCoverage::find($request->request_id);

        if ($warranty && $warranty->certificate_file == null) {
            $hasPermission = PermissionService::checkHasPermission('warranty_issue_certificate');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

            $directory = Storage::makeDirectory('public/WarrantyCertificates/' . Str::slug($warranty->store_name) . '/' . Str::slug($warranty->first_name . ' ' . $warranty->last_name), '775');

            $uuid = Str::uuid();

            $fullPath = Storage::path('public/WarrantyCertificates/' . Str::slug($warranty->store_name) . '/' . Str::slug($warranty->first_name . ' ' . $warranty->last_name) . '/warranty-' . Str::slug($warranty->products[0]->product_title) . $uuid . '.pdf');

            $pathToSave = 'WarrantyCertificates/' . Str::slug($warranty->store_name) . '/' . Str::slug($warranty->first_name . ' ' . $warranty->last_name).'/warranty-' . Str::slug($warranty->products[0]->product_title) . $uuid . '.pdf';

            $pdf = new \FPDF('L', 'mm', 'A4');
            $pdf->AddPage('L');
            $pdf->Image('https://sites.bckcode.com.br/warranty-model.png', 0, 0, 300, 210, 'png');
            $pdf->SetFont('helvetica');
            $pdf->SetFontSize(13);
            $pdf->Text(100, 138.5, Str::upper(mb_convert_encoding($warranty->store_name, 'UTF-8', null)));
            $pdf->Text(122, 146.5, $warranty->date);
            $pdf->Text(134, 155, $warranty->first_name . ' ' . $warranty->last_name);
            $pdf->Text(146, 162.5, $warranty->address_line_1 . ', ');
            $pdf->Text(146, 167.5, $warranty->city . ', ' . $warranty->state . ', ');
            $pdf->Text(146, 172.5, $warranty->zipcode);
            $pdf->Output('F', $fullPath, true);
            $pdf->Close();

            $warranty->certificate_file = $pathToSave;
            $warranty->status = 'finished';
            $warranty->save();

            Mail::to($warranty->email)
                ->send(new MailWarranty($warranty));

            return redirect(asset('storage/'.$pathToSave));
        } else {
            $hasPermission = PermissionService::checkHasPermission('warranty_view_certificate');

            if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

            return redirect(asset('storage/'.$warranty->certificate_file));
        }
    }

    public function changeStatus(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('warranty_change_status');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $warranty = WarrantyCoverage::find($request->request_id);

        if (!$warranty) {
            return redirect()->back()->withErrors('Unable to change status. Try again later.');
        }

        $warranty->status = $request->new_status;
        $warranty->save();

        return redirect()->back()->withSuccess('The certificate status has been successfully changed!');

    }

    public function edit(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('warranty_view');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $product = new Product();
        $category = new Category();

        $data = [
            'warranty' => WarrantyCoverage::find($request->warranty_id),
            'products' => $product->getProducts(),
            'categories' => $category->getAllCategories()
        ];

        return view('admin.warranty.edit', $data);
    }

        public function update(Request $request)
    {
                                $hasPermission = PermissionService::checkHasPermission('warranty_view');

        if (!$hasPermission) {
            return redirect()->back()->withErrors('You are not allowed to do that.');
        }

        $warranty = WarrantyCoverage::find($request->warranty_id);

        if (!$warranty) {
            return redirect()->back()->withErrors('Warranty not found.');
        }

                try {
            // Atualizar direto sem validação complexa
            $warranty->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address_line_1' => $request->address_line_1,
                'address_line_2' => $request->address_line_2,
                'city' => $request->city,
                'state' => $request->state,
                'zipcode' => $request->zipcode,
                'store_name' => $request->store_name,
                'product_id' => $request->product_id,
                'date' => $request->date,
                'quantity' => $request->quantity,
                'status' => $request->status,
                'observations' => $request->observations,
            ]);

            return redirect()->route('admin.warranty.view', $warranty->id)
                             ->withSuccess('Warranty updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Error: ' . $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        $warranty = WarrantyCoverage::find($request->warranty_id);

        $warranty->delete();

        return redirect()->back()->withSuccess('The certificate has benn deleted.');
    }
}
