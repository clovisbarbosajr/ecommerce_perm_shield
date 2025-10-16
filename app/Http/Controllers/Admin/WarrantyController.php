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
            'warranties' => WarrantyCoverage::with('products')->orderBy('id', 'desc')->get()
        ];

        return view('admin.warranty.index', $data);
    }

    public function view(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('warranty_view');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = [
            'warranty' => WarrantyCoverage::with('products')->find($request->warranty_id)
        ];

        return view('admin.warranty.view', $data);
    }

    public function issueCertificate(Request $request)
    {
        try {
            Log::info('Starting issueCertificate for request_id: ' . $request->request_id);

            $warranty = WarrantyCoverage::with('products')->find($request->request_id);

            if (!$warranty) {
                Log::error('Warranty not found for ID: ' . $request->request_id);
                return redirect()->back()->withErrors('Warranty not found.');
            }

            Log::info('Warranty found: ' . $warranty->id . ' - Customer: ' . $warranty->first_name);

            if ($warranty && $warranty->certificate_file == null) {
                $hasPermission = PermissionService::checkHasPermission('warranty_issue_certificate');

                if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

                Log::info('Creating certificate for warranty ID: ' . $warranty->id);

                $directory = Storage::makeDirectory('public/WarrantyCertificates/' . Str::slug($warranty->store_name) . '/' . Str::slug($warranty->first_name . ' ' . $warranty->last_name), '775');

                $uuid = Str::uuid();

                // Usar o primeiro produto para o nome do arquivo, ou um nome genérico se não houver produtos
                $productTitle = $warranty->products->isNotEmpty()
                    ? $warranty->products->first()->product_title
                    : 'warranty';

                $fullPath = Storage::path('public/WarrantyCertificates/' . Str::slug($warranty->store_name) . '/' . Str::slug($warranty->first_name . ' ' . $warranty->last_name) . '/warranty-' . Str::slug($productTitle) . $uuid . '.pdf');

                $pathToSave = 'WarrantyCertificates/' . Str::slug($warranty->store_name) . '/' . Str::slug($warranty->first_name . ' ' . $warranty->last_name).'/warranty-' . Str::slug($productTitle) . $uuid . '.pdf';

                Log::info('PDF path: ' . $pathToSave);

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

                Log::info('Certificate created successfully. Sending email to: ' . $warranty->email);

                // Tentar enviar o email
                try {
                    // Verificar se o warranty tem todos os dados necessários
                    if (!$warranty->email) {
                        Log::error('Warranty email is null for warranty ID: ' . $warranty->id);
                        throw new \Exception('Warranty email is null');
                    }

                    if (!$warranty->certificate_file) {
                        Log::error('Certificate file is null for warranty ID: ' . $warranty->id);
                        throw new \Exception('Certificate file is null');
                    }

                    // Verificar se o arquivo existe no storage
                    if (!Storage::exists('public/' . $warranty->certificate_file)) {
                        Log::error('Certificate file does not exist in storage: ' . $warranty->certificate_file);
                        throw new \Exception('Certificate file does not exist in storage');
                    }

                    Log::info('All validations passed, sending email...');

                    // Verificar se o warranty tem dados válidos antes de enviar
                    Log::info('Warranty data before email:');
                    Log::info('- ID: ' . $warranty->id);
                    Log::info('- Email: ' . $warranty->email);
                    Log::info('- First Name: ' . $warranty->first_name);
                    Log::info('- Certificate File: ' . $warranty->certificate_file);

                    // Testar a criação do email antes de enviar
                    try {
                        $mailWarranty = new MailWarranty($warranty);
                        Log::info('MailWarranty object created successfully');

                        // Testar o build do email
                        $builtEmail = $mailWarranty->build();
                        Log::info('Email built successfully');

                        // Verificar se o email tem conteúdo
                        if (method_exists($builtEmail, 'getHtmlBody')) {
                            $htmlBody = $builtEmail->getHtmlBody();
                            Log::info('Email HTML body length: ' . (is_string($htmlBody) ? strlen($htmlBody) : 'not a string'));
                        }

                    } catch (\Exception $buildError) {
                        Log::error('Error building email: ' . $buildError->getMessage());
                        Log::error('Build error stack trace: ' . $buildError->getTraceAsString());
                        throw $buildError;
                    }

                    Mail::to($warranty->email)
                        ->send(new MailWarranty($warranty));

                    Log::info('Email sent successfully');
                } catch (\Exception $emailError) {
                    Log::error('Error sending email: ' . $emailError->getMessage());
                    Log::error('Email error stack trace: ' . $emailError->getTraceAsString());

                    // Não interromper o fluxo, apenas logar o erro
                    // O certificado já foi criado, então o usuário pode baixá-lo
                }

                return redirect(asset('storage/'.$pathToSave));
            } else {
                $hasPermission = PermissionService::checkHasPermission('warranty_view_certificate');

                if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

                return redirect(asset('storage/'.$warranty->certificate_file));
            }
        } catch (\Exception $e) {
            Log::error('Error issuing warranty certificate: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()->withErrors('Error issuing certificate: ' . $e->getMessage());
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
            'warranty' => WarrantyCoverage::with('products')->find($request->warranty_id),
            'products' => $product->getProducts([1, 7, 8, 9]),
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
            // Atualizar dados básicos da warranty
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
                'date' => $request->date,
                'status' => $request->status,
                'observations' => $request->observations,
            ]);

            // Atualizar produtos se fornecidos
            if ($request->has('products') && is_array($request->products)) {
                $warranty->syncProducts($request->products);
            }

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

        return redirect()->back()->withSuccess('The certificate has been deleted.');
    }
}
