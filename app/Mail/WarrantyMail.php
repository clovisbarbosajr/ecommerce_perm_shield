<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WarrantyMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

     public $warranty;

    public function __construct($data)
    {
        $this->warranty = $data['warranty_request'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.warranty-request-notification',[
            $this->warranty
        ])
        ->from('admin@permshield.com', "Permshield")
        ->subject('A new warranty certificate was requested via the website form!');
    }
}
