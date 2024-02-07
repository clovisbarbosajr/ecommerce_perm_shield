<?php

namespace App\Http\Controllers\Shop;

use Illuminate\Http\Request;
use FlyingLuscas\Correios\Client;
use App\Http\Controllers\Controller;
use App\Models\Shipping;

class ShippingController extends Controller
{
    public function calculate(Request $request)
    {
        $request->validate([
            'zipcode' => ['required']
        ]);

        $shipping = new Shipping();

        return response()->json($shipping->calculate($request->zipcode));
    }

    public function getAddressByCep(Request $request)
    {
        $shipping = new Shipping();

        return response()->json($shipping->getAddressByCep($request->zipcode));
    }
}
