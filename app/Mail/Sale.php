<?php

namespace App\Mail;

use Illuminate\View\View;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class Sale extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $view;
    public $id;
    public $customer;
    public $subject;

    public function __construct($data)
    {
        $this->view = $data['view'];
        $this->id = $data['idSale'];
        $this->customer = $data['customer'];
        $this->subject = $data['subject'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view($this->view, [
            $this->id,
            $this->customer
            ])
            ->from(env('SAMPLES_EMAIL', 'admin@permshield.com'), 'Permshield')
            ->subject($this->subject)
            ->tag('Permshield');
    }
}
