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
        $html = view('mail.order-received', [
            'address' => $this->address,
            'customer' => $this->customer,
            'sale' => $this->sale
        ])->render();

        return $this
            ->from(env('SAMPLES_EMAIL', 'noreply@permshield.com'), 'PermShield')
            ->subject('PermShield - Hello, '.PrimeiroNome($this->customer->customer_name).'! We received your order sample  #'.$this->sale->id.'!!')
            ->tag('PermShield')
            ->html($html);
    }
}
