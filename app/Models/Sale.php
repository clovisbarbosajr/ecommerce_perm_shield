<?php

namespace App\Models;

use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;

class Sale extends Model
{
    protected $fillable = [
        'customer_id',
        'customer_address_id',
        'cupom_code',
        'value_discount',
        'value_total',
        'value_purchase',
        'value_shipping',
        'shipping_type',
        'shipping_code',
        'sale_status',
        'payment_type',
        'payment_status',
        'payment_token',
        'details',
        'payment_confirmed_at'
    ];

    /**
     * Eloquent relationship: Sale belongs to a Customer.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function newSale($request)
    {
        $cart = new CartM();
        $salesProducts = new SaleProduct();
        $customer = Auth::user();

        $cartContent = $cart->getCart();

        $sale = $this::create([
            'customer_id' => $customer->id,
            'customer_address_id' => $request->addressId,
            'value_total' => $request->total,
            'value_purchase' => floatval($cart->getSubtotal()),
            'value_shipping' => $request->shippingValue,
            'shipping_type' => $request->shippingMethod,
            'shipping_code' => '',
        ]);

        foreach ($cartContent as $cItem){
            $salesProducts->insertProductInSale($sale->id, $cItem);
        }

        return $sale->id;
    }

    public function getSale($sale_id)
    {
        $customer = Auth::user();

        $sale = $this::find($sale_id);

        if ($sale->customer_id == $customer->id) {
            return $sale;
        } else {
            return false;
        }
    }

    public function getSaleData($sale_id)
    {
        $saleProduct = new SaleProduct();
        $sale = $this::find($sale_id);

        $sale->productsSale = $saleProduct->getProductsFromSale($sale_id);

        return $sale;
    }

    public function getOrders($id_customer, $limit = null)
    {
        return $this::where('customer_id', $id_customer)
            ->limit($limit)
            ->orderBy('id', 'DESC')
            ->get();
    }

    public function getAllSales()
    {
        $customer = new Customer();

         $sales = $this::orderBy('id', 'desc')
            ->get();

        for ($q=0;$q<count($sales);$q++) {
            $sales[$q]->customerData = $customer::find($sales[$q]->customer_id);
        }

        return $sales;
    }

    public function updatePaymentStatus($data)
    {
        $sale = $this::find($data[0]['idSale']);
        $sale->payment_status = $data[0]['status'];
        $sale->save();

        return true;
    }

    public function updateSaleStatus($data)
    {
        $sale = $this::find($data[0]['idSale']);
        $sale->sale_status = $data[0]['status'];
        $sale->save();

        return true;
    }

    public function updateShippingCode($data)
    {
        $sale = $this::find($data[0]['idSale']);
        $sale->shipping_code = $data[0]['shippingCode'];
        $sale->save();

        return true;
    }
}
