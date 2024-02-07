<?php

namespace App\Http\Controllers\Shop;

use App\Models\Juno;
use App\Models\Sale;
use App\Models\SaleProduct;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Receipt;
use Exception;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function selectPaymentType(Request $request)
    {
        // $request->validate([
        //     'id_sale' => ['required']
        // ]);

        $sale = new Sale();
        $saleProduct = new SaleProduct();

        $saleResum = $sale->getSale($request->id_sale);

        if ($saleResum){
            $data = [
                'orderResum' => $saleResum,
                'cart' => $saleProduct->getProductsFromSale($request->id_sale)
            ];

            return view('shop.payments', $data);
        } else {
            return redirect()->back();
        }
    }

    public function pix(Request $request)
    {
        $juno = new Juno();

        $juno->pix();
    }

    public function getBillet(Request $request)
    {
        $customer = Auth::user();
        $sale = new Sale();

        $saleData = $sale->getSale($request->id_sale);

        if ($saleData) {
            if ($saleData->billet_link) {
                return redirect($saleData->billet_link);
            } else {
                $juno = new Juno();
                $billetData = $juno->getBillet($customer, $saleData->value_total, $request->id_sale);

                return redirect($billetData['data']['charges'][0]['link']);
            }
        }

        return redirect()->back()->withErrors('Falha ao encontrar a sua compra');
    }

    public function payWithCreditCard(Request $request)
    {
        $request->validate([
            'cardData' => ['required'],
            'cardHash' => ['required'],
            'orderId' => ['required', 'numeric']
        ]);

        try {
            $juno = new Juno();
            $sale = new Sale();

            $saleData = $sale->getSale($request->orderId);

            if ($saleData) {
                $juno->payWithCC($request->cardData, $request->cardHash, $request->orderId, $saleData, $request->installments);
                return response()->json([
                    'error' => false,
                    'message' => 'Cobrança efetuada com sucesso!',
                    'redirectTo' => route('payment.greats')
                ]);
            }

        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function sendReceipt(Request $request)
    {
        $request->validate([
            'receipt' => ['required']
        ]);

        $receipt = new Receipt();
        $receipt->sendReceipt($request->id_sale, $request->file('receipt'));

        return redirect()->route('payment.greats');
    }

    public function greats(Request $request)
    {
        return view('shop.greats');
    }
}
