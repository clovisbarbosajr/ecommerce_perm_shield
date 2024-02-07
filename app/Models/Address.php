<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $table = 'customer_addresses';
    protected $fillable = [
        'id_customer',
        'address_name',
        'zipcode',
        'street',
        'number',
        'complement',
        'neighbourhood',
        'city',
        'state',
        'celphoneP',
        'celphoneS'
    ];

    public function getAll()
    {
        $customer = Auth::user();

        return $this::where('id_customer', $customer->id)
            ->get();
    }

    public function newAddress($request)
    {
        $customer = Auth::user();

        return $this::create([
            'id_customer' => $customer->id,
            'address_name' => $request->address_name,
            'zipcode' => $request->zipcode,
            'street' => $request->street,
            'number' => $request->number,
            'complement' => ($request->complement)?$request->complement:' ',
            'neighbourhood' => $request->neighbohood,
            'city' => $request->city,
            'state' => $request->state,
            'celphoneP' => $request->primaryPhone,
            'celphoneS' => $request->secondaryPhone
        ]);
    }

    public function getAddressData($id_address)
    {
        return $this::find($id_address);
    }

    public function getFirst($id_customer)
    {
        return $this::where('id_customer', $id_customer)
            ->first();
    }

    public function updateAddress($addressData)
    {
        $address = $this::find($addressData->id);
        $address->address_name = $addressData->address_name;
        $address->zipcode = $addressData->zipcode;
        $address->street = $addressData->street;
        $address->number = $addressData->number;
        $address->complement = $addressData->complement;
        $address->neighbourhood = $addressData->neighbohood;
        $address->city = $addressData->city;
        $address->state = $addressData->state;
        $address->celphoneP = $addressData->primaryPhone;
        $address->celphoneS = $addressData->secondaryPhone;
        $address->save();

        return true;
    }
}
