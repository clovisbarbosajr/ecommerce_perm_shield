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
            ->from('compras@dopaminefit.com.br', 'Dopamine.fit')
            ->subject($this->subject)
            ->tag('Dopamine');
    }
}
