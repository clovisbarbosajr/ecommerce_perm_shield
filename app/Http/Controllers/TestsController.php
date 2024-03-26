<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\CartM;
use App\Mail\NewOrder;
use App\Models\Address;
use App\Models\Customer;
use App\Http\Controllers\Controller;

class TestsController extends Controller
{
    public function emailTest()
    {
        $address = new Address();
        $sale = new Sale();
        $cart = new CartM();
        $customer = new Customer();
        $saleData = $sale->getSaleData(9);
        $customerData = $customer::find($saleData->customer_id);

        $cart->destroyCart();

        $newOrderMail = new NewOrder([
            'addressData' => $address::find($saleData->customer_address_id),
            'saleData' => $saleData,
            'customerData' => $customerData
        ]);

        return $newOrderMail;
    }
}
