<?php

namespace App\Http\Controllers\Shop;

use Exception;
use App\Models\Sale;
use App\Models\Address;
use App\Models\Customer;
use App\Models\SaleProduct;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProductRating;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;

class CustomerController extends Controller
{
    public function requestRecoveryView (Request $request)
    {

        return view('template.request-recovery-password');

    }
    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email']
        ]);

        $customer = new Customer();

        try {

            return $customer->verifyEmail($request->email);
        } catch (Exception $e){
            return response()->json([
                'errors' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function vLogin(Request $request)
    {
        if (!Auth::guard('customer')->check()) {



            return view('template.login');

        } else {
            return redirect()->route('customer.home');
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::guard('customer')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->back();
        }

        return back()->withErrors([
            'email' => 'Incorrect email or password.',
        ]);
    }

    public function logOut(Request $request) {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function register(Request $request)
    {
        $customer = new Customer();

        $request->validate([
            'email' => ['required', 'email', 'unique:customers'],
            'customer_name' => ['required'],
            'password' => ['required']
        ]);

        try{
            $customer->register($request);

            $credentials = $request->validate([
                'email' => ['required', 'email','unique:customers'],
                'password' => ['required']
            ]);

            if (Auth::guard('customer')->attempt($credentials)) {
                $request->session()->regenerate();

                return redirect()->intended('customer');
            }

            return back()->withErrors([
                'email' => 'Incorrect email or password.',
            ]);

        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }
    }

    public function recovery(Request $request)
    {
        // enviar email de alterar senha
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status;
    }

    public function recoveryView(Request $request)
    {
        $data = [
            'token' => $request->token
        ];

        return view('template.customer-area.recovery-password', $data);
    }

    public function recoveryAction(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
                ? redirect()->route('customer.login')->with('status', __($status))
                : back()->withErrors(['email' => [__($status)]]);
    }

    public function index()
    {
        $address = new Address();
        $sale = new Sale();

        $user = Auth::user();

        $data = [
            'lastOrders' => $sale->getOrders($user->id, 5),
            'allOrders' => $sale->getOrders($user->id),
            'addresses' => $address->getAll(),
            'userData' => Auth::user()
        ];

        return view('template.customer-area.main', $data);
    }

    public function customerUpdate(Request $request)
    {
        $customer = new Customer();
        $customer->updateCustomer($request);

        return redirect()->back();
    }

    public function passwordUpdate(Request $request)
    {
        $customer = new Customer();
        $customer->updatePassword($request);

        return redirect()->back();
    }

    public function myOrder(Request $request)
    {
        $address = new Address();
        $sale = new Sale();
        $saleProduct = new SaleProduct();

        $saleData = $sale->getSale($request->id);

        $data = [
            'saleData' => $saleData,
            'saleProducts' => $saleProduct->getProductsFromSale($request->id),
            'addressData' => $address->getAddressData($saleData->customer_address_id)
        ];

        return view('template.customer-area.pages.order', $data);
    }

    public function address(Request $request)
    {
        $address = new Address();

        $data = [
            'addressData' => $address->getAddressData($request->id)
        ];

        return view('shop.customer-area.pages.user-address', $data);
    }

    public function addressUpdate(Request $request)
    {

        $address = new Address();

        if ($address->updateAddress($request)) {
            return redirect()->back()->withSuccess('Endereço Atualizado');
        } else {
            return redirect()->back()->withErrors('Não foi possível atualizar o endereço');
        }
    }

    public function createOrUpdateProductRate(Request $request)
    {
        if ($request->id_rating === null) {
            // Criar avaliação

            $data = $request->only(['id_product', 'stars', 'title', 'description']);
            $data['id_customer'] = Auth::user()->id;

            $rating = ProductRating::create($data);

            return redirect()->back()->withSuccess('Your review has been sended!');

        } else {
            // editar avaliação
            $rating = ProductRating::find($request->id_rating);
            $rating->stars = $request->stars;
            $rating->title = $request->title;
            $rating->description = $request->description;
            $rating->save();

            return redirect()->back()->withSuccess('Your review has been edited!');
        }
    }
}
