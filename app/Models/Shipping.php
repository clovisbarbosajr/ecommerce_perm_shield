<?php

namespace App\Models;

use FlyingLuscas\Correios\Client;
use FlyingLuscas\Correios\Service;
use Illuminate\Database\Eloquent\Model;
use Gloudemans\Shoppingcart\Facades\Cart;

class Shipping extends Model
{
    public function calculate($zip_destination)
    {
        $correios = new Client();
        $cart = new CartM();

        $dimentions = $cart->getCartDimentions();

        $shipping = $correios->freight()
            ->origin(29175456)
            ->destination($zip_destination)
            ->services(Service::SEDEX, Service::PAC)
            ->item(16, 16, 16, .15, Cart::count())
            ->calculate();

        $location = $this->getAddressByCep($zip_destination);

        if ($location['uf'] === "ES") {
            $shipping[2] = $this->getCustomShippings($location['city']);
        }

        return $shipping;
    }

    private function getCustomShippings($city) {
        $citiesAvaliables = [
            'Serra',
            'Vitória',
            'Vila Velha'
        ];

        if (in_array($city, $citiesAvaliables)) {
            $price = 0;

            switch ($city) {
                case ('Serra'):
                    $price = 10.00;
                    break;
                case ('Vitória'):
                    $price = 15.00;
                    break;
                case ('Vila Velha'):
                    $price = 20.00;
                    break;
            }

            return [
                "name" => "Motoboy",
                "code" => "0001",
                "price" => $price,
                "deadline" => 2,
            ];
        }
    }

    public function getAddressByCep($zipCode)
    {
        $correios = new Client();

        return $correios->zipcode()->find($zipCode);
    }

}
