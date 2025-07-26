<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class MailWarranty extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

     public $warranty;

    public function __construct($warranty)
    {
        $this->warranty = $warranty;
    }


    public function attachments(): array
    {
        return [
            Attachment::fromStorage($this->warranty->certificate_file)
                ->as('Warranty-certificate.pdf')
                ->withMime('application/pdf')
        ];
    }

    public function build()
    {
        $html = view('mail.warranty-certificate', [
            'warranty' => $this->warranty
        ])->render();

        return $this
            ->from(env('WARRANTY_EMAIL', 'noreply@permshield.com'), 'PermShield')
            ->subject('PermShield - Hello, '.PrimeiroNome($this->warranty->first_name).'! Your warranty certificate has been issued!')
            ->tag('PermShield')
            ->html($html);
    }
}
