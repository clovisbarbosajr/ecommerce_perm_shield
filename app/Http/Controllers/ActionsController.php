<?php

namespace App\Http\Controllers;

use App\Mail\ContactForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ActionsController extends Controller
{
    public function sendContactForm(Request $request)
    {
        $data = $request->only(['name', 'email', 'phone', 'subject', 'msg']);

        $registerEmail = new ContactForm($data);

        Mail::to(env('CONTACT_FORM_EMAIL', 'originalalison@gmail.com'))
            ->send($registerEmail);

        return back()->with('success', 'Thank You. Your Message has been Submitted!');
    }
}
