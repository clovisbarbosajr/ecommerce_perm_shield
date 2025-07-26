<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewOrderToAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $addressData;
    public $saleData;
    public $customerData;

    public function __construct($data)
    {
        $this->addressData = $data['addressData'];
        $this->saleData = $data['saleData'];
        $this->customerData = $data['customerData'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $html = view('mail.new-order-notification-admin', [
            'addressData' => $this->addressData,
            'saleData' => $this->saleData,
            'customerData' => $this->customerData
        ])->render();

        return $this
            ->from('admin@permshield.com', 'Permshield')
            ->subject('A new sample request has been created by the website')
            ->html($html);
    }
}
