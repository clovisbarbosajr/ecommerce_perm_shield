<?php

namespace App\Http\Controllers\Shop;

use stdClass;
use Exception;
use App\Models\Sale;
use App\Models\CartM;
use App\Mail\NewOrder;
use App\Models\Address;
use App\Models\Customer;
use App\Models\Variation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\MailToAdminJob;
use App\Jobs\MailToCustomerJob;
use App\Mail\NewOrderToAdminMail;
use App\Services\ZipCodeBaseService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = new CartM();

        $data = [
            'cartItems' => $cart->getCart()
        ];

        return view('template.cart', $data);
    }

    public function getCart()
    {
        $cart = new CartM();

        return response()->json($cart->getCart());
    }

    public function addToCart(Request $request)
    {
        try {
            $request->validate([
                'id_product' => ['required'],
            ]);

            $cart = new CartM();
            $variations = new Variation();
            $variationsHandled = $variations->handleVariationsToCart($request->variations);

            if ($cart->count() >= env('LIMIT_SAMPLES_TO_ORDER', 2)) {
                throw new Exception('You can only add '.env('LIMIT_SAMPLES_TO_ORDER_TEXT', 'two').' samples to your request!');
            }

            $cartResponse = $cart->addToCart($request->id_product, $request->product_name, $request->product_qty, $request->product_price, $variationsHandled);

            return response()->json([
                'error' => false,
                'data' => $cartResponse
            ]);

        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function removeToCart(Request $request)
    {
        CartM::removeToCart($request->row_id);

        return redirect()->back()->withSuccess("The sample has been successfully removed from your order!");
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'rowId' => ['required'],
            'quantity' => ['required', 'numeric']
        ]);

        $cart = new CartM();

        $response = $cart->updateQuantity($request->rowId, $request->quantity);

        return response()->json($response);
    }

    public function getInfo(Request $request)
    {
        $request->validate([
            'rowId' => ['required']
        ]);

        $cartM = new CartM();
        return response()->json($cartM->getInfo($request->rowId));
    }

    public function destroyCart()
    {
        $cart = new CartM();

        try {
            $cart->destroyCart();

            return redirect()->back();
        } catch (Exception $e) {
            return redirect()->back()->with('errors', $e);
        }
    }
    public function getSubTotal()
    {
        $cart = new CartM();

        return  response()->json($cart->getSubtotal());
    }
    public function getSubtotalUnformated()
    {
        $cart = new CartM();

        return response()->json($cart->getSubtotalUnformated());
    }
    public function finishOrder()
    {
        if (!Auth::guard('customer')->check()) {
            $cart = new CartM();

            $data = [
                'cart' => $cart->getCart()
            ];

            return view('template.finish-order', $data);
        } else {
            return redirect()->route('cart.confirm-shipping');
        }
    }

    public function confirmShipping(Request $request1)
    {
        $address = new Address();
        $cart = new CartM();

        $data = [
            'cart' => $cart->getCart(),
            'addresses' => $address->getAll(),
            'clientData' => Auth::user()
        ];

        // dd($cart->getCart());

        return view('template.confirm-shipping', $data);
    }

    public function vLogin()
    {
        return view('shop.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::guard('customer')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('cart.confirm-shipping');
        }

        return back()->withErrors([
            'email' => 'Incorrect e-mail or password.',
        ]);
    }

    public function register(Request $request)
    {
        $customer = new Customer();

        $request->validate([
            'email' => ['required', 'email'],
            'customer_name' => ['required'],
            'password' => ['required']
        ]);

        try {
            $customer->register($request);

            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required']
            ]);

            if (Auth::guard('customer')->attempt($credentials)) {
                $request->session()->regenerate();

                return redirect()->route('cart.confirm-shipping');
            }

            return back()->withErrors([
                'email' => 'Incorrect email or password.',
            ]);
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }
    }

    public function postNewAddress(Request $request)
    {
        $address = new Address();

        $request->validate([
            'address_name' => ['required'],
            'zipcode' => ['required'],
            'street' => ['required'],
            // 'number' => ['required'],
            // 'neighbohood' => ['required'],
            'city' => ['required'],
            'state' => ['required'],
            'primaryPhone' => ['required'],
        ]);

        try {
            $response = $address->newAddress($request);

            return response()->json($response);
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    }

    public function getAddressData(Request $request)
    {
        $address = new Address();

        try {
            $addressData = $address->getAddressData($request->addressId);

            return response()->json($addressData);
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }

        return response()->json($request);
    }

    public function closeCart(Request $request)
    {
        $request->validate([
            'shippingValue' => ['required'],
            // 'shippingMethod' => ['required'],
            'addressId' => ['required'],
            'total' => ['required'],
        ]);

        try {
            $address = new Address();
            $sale = new Sale();
            $cart = new CartM();
            $customer = new Customer();
            $saleId = $sale->newSale($request);

            $saleData = $sale->getSaleData($saleId);
            $customerData = $customer::find($saleData->customer_id);

            $cart->destroyCart();

            // Enviar email pro admin ao fechar nova solicitação

            $adminEmail = new NewOrderToAdminMail([
                'addressData' => $address::find($saleData->customer_address_id),
                'saleData' => $saleData,
                'customerData' => $customerData
            ]);

            MailToAdminJob::dispatch($adminEmail);
            // Mail::to(env('SAMPLES_EMAIL', 'samples@permshield.com'))
            //     ->send($adminEmail);

            $newOrderMail = new NewOrder([
                'addressData' => $address::find($saleData->customer_address_id),
                'saleData' => $saleData,
                'customerData' => $customerData
            ]);

            // Enviar Email Para Fila
            MailToCustomerJob::dispatch($newOrderMail, $customerData);

            // return $newOrderMail;


            // Mail::to($customerData->email)
            //     ->send($newOrderMail);

            return response()->json($saleId);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getDataByZipcode(Request $request)
    {
        try {
            $zipcodeData = ZipCodeBaseService::searchByZipCode($request->zipcode);

            return response()->json($zipcodeData);
        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }
}
