<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use App\Mail\ContactForm;
use App\Mail\WarrantyMail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\WarrantyCoverage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class ActionsController extends Controller
{

    private $environment;

    public function __construct()
    {
        $this->environment = env('ENVIRONMENT', 'production');
    }

    /**
     * Valida o reCAPTCHA
     */
    private function validateRecaptcha($recaptchaResponse)
    {
        $secretKey = env('RECAPTCHA_SECRET_KEY');

        if (!$secretKey) {
            // Se não houver chave secreta configurada, retorna true para não bloquear
            return true;
        }

        try {
            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $recaptchaResponse,
                'remoteip' => request()->ip(),
            ]);

            $result = $response->json();

            return isset($result['success']) && $result['success'] === true;
        } catch (\Exception $e) {
            // Em caso de erro na validação, retorna false para bloquear
            return false;
        }
    }

    public function sendContactForm(Request $request)
    {
        // 1) Honeypot simples – se preenchido consideramos spam e encerramos silenciosamente
        if ($request->filled('website')) {
            // Responde como sucesso para não levantar suspeitas do bot
            return back()->with('success', 'Thank You. Your Message has been Submitted!');
        }

        // 2) Validação dos campos do formulário (inclui honeypot vazio)
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:50',
            'subject' => 'nullable|string|max:255',
            'msg'     => 'required|string',
            'website' => 'nullable|max:0', // honeypot deve permanecer vazio
        ]);

        // 3) Valida reCAPTCHA
        $recaptchaResponse = $request->input('g-recaptcha-response');
        if (!$this->validateRecaptcha($recaptchaResponse)) {
            return back()->withErrors(['recaptcha' => 'reCAPTCHA validation failed. Please try again.']);
        }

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
        // Validar reCAPTCHA
        if ($this->environment === 'production') {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            if (!$this->validateRecaptcha($recaptchaResponse)) {
                return back()->withErrors(['recaptcha' => 'reCAPTCHA validation failed. Please try again.']);
            }
        }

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

        $folderName = Str::slug($request->store_name . ' ' . $request->first_name);

        $data['invoice_file'] = $upload->handleUpload($request->file('invoice_field'), 'invoices', $folderName);

        // Criar a warranty sem produtos
        $warranty = WarrantyCoverage::create($data);

        // Adicionar produtos à warranty
        if ($request->has('products') && is_array($request->products)) {
            $warranty->attachProducts($request->products);
        }

        // Enviar email pro admin
        if ($this->environment === 'production') {
            $warrantyMail = new WarrantyMail([
                'warranty_request' => $warranty
            ]);

            Mail::to(env('WARRANTY_EMAIL', 'warranty@permshield.com'))
                ->send($warrantyMail);
        }

        if ($warranty) {
            return redirect()->back()->withSuccess('Success! Your warranty registration has been sent for analysis!');
        }

        return redirect()->back()->withErrors('Oops... There was an error sending your warranty registration. Try again later.');
    }
}
