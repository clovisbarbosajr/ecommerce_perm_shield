<?php

namespace App\Mail;

use App\Traits\EmailAssetTrait;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactForm extends Mailable
{
    use Queueable, SerializesModels, EmailAssetTrait;

    /**
     * Create a new message instance.
     *
     * @return void
     */

     public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $html = view('mail.contact-form', $this->data)->render();

        // Processa o conteúdo para garantir que os assets sejam resolvidos corretamente
        $html = $this->processEmailContent($html);

        return $this
            ->from('noreply@permshield.com')
            ->subject('New Submission From Contact Form Website PermShield')
            ->html($html);
    }
}
