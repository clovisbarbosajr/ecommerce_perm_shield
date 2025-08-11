<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use App\Mail\ContactForm;
use App\Mail\WarrantyMail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\WarrantyCoverage;
use Illuminate\Support\Facades\Mail;

class ActionsController extends Controller
{
    public function sendContactForm(Request $request)
    {
        $data = $request->only(['name', 'email', 'phone', 'subject', 'msg']);

        // Se o parâmetro preview estiver presente, retorna o template do email
        if ($request->has('preview') || $request->get('preview') === 'true') {
            return view('mail.contact-form', $data);
        }

        $registerEmail = new ContactForm($data);

        Mail::to(env('CONTACT_FORM_EMAIL', 'sales@permshield.com'))
            ->send($registerEmail);

        return back()->with('success', 'Thank You. Your Message has been Submitted!');
    }

    public function sendWarrantyForm(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'email' => ['required', 'email'],
            'phone' => 'required',
            'address_line_1' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zipcode' => 'required',
            'store_name' => 'required',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'invoice_field' => 'required',
        ]);

        $upload = new Upload();

        $data = $request->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'address_line_1',
            'address_line_2',
            'city',
            'state',
            'zipcode',
            'store_name',
            'date',
        ]);

        $folderName = Str::slug($request->store_name.' '.$request->first_name);

        $data['invoice_file'] = $upload->handleUpload($request->file('invoice_field'), 'invoices', $folderName);

        // Criar a warranty sem produtos
        $warranty = WarrantyCoverage::create($data);

        // Adicionar produtos à warranty
        if ($request->has('products') && is_array($request->products)) {
            $warranty->attachProducts($request->products);
        }

        // Enviar email pro admin
        $warrantyMail = new WarrantyMail([
            'warranty_request' => $warranty
        ]);

        Mail::to(env('WARRANTY_EMAIL', 'warranty@permshield.com'))
            ->send($warrantyMail);

        if ($warranty) {
            return redirect()->back()->withSuccess('Success! Your warranty registration has been sent for analysis!');
        }

        return redirect()->back()->withErrors('Oops... There was an error sending your warranty registration. Try again later.');
    }
}
