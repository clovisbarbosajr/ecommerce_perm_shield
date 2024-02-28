<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ZipCodeBaseService
{

    public static $api_key = "f19dba40-d658-11ee-966f-0357dad7cd16";
    public static $base_api = "https://app.zipcodebase.com/api/v1/";

    public static function searchByZipCode($zipcode)
    {

        $request = Http::withHeaders([
            "Content-Type" => 'application/json',
            'apiKey' => self::$api_key
        ])
            ->get(self::$base_api.'search?codes='.$zipcode.'&country=US')->json();

        return $request;

    }

}
