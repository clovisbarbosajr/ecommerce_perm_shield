<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewOrder extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $address;
    public $customer;
    public $sale;

    public function __construct($data)
    {
        $this->address = $data['addressData'];
        $this->customer = $data['customerData'];
        $this->sale = $data['saleData'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.order-received')
            ->with([
                'address' => $this->address,
                'customer' => $this->customer,
                'sale' => $this->sale
            ])
            ->from('compras@dopaminefit.com.br', 'Dopamine.fit')
            ->subject('Dopamine.Fit - Olá, '.PrimeiroNome($this->customer->customer_name).'! Recebemos seu pedido #'.$this->sale->id.'!!')
            ->tag('Dopamine');
    }
}
