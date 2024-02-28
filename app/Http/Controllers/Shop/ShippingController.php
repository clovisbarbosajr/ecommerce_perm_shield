<?php

namespace App\Http\Controllers\Shop;

use Exception;
use App\Models\Shipping;
use Illuminate\Http\Request;
use FlyingLuscas\Correios\Client;
use App\Http\Controllers\Controller;
use App\Services\ZipCodeBaseService;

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
        try {
            $zipcodeData = ZipCodeBaseService::searchByZipCode($request->zipcode);

            return response()->json([
                'error' => false,
                'data' => $zipcodeData['results'][$request->zipcode]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }
}
