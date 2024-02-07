<?php

namespace App\Models;

use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Juno extends Model
{
    public function getAuthorization()
    {
        $ch = curl_init();
        $client_id = 'KYR5qhlhXFjnW5SI';
        $client_secret = '|S>_}<N<2|EJyCVGe>NMDo+bRq2+}9@b';
        $credential = $client_id.':'.$client_secret;

        $data = [
            'grant_type'=>'client_credentials'
        ];

        curl_setopt($ch, CURLOPT_URL, "https://sandbox.boletobancario.com/authorization-server/oauth/token");
        curl_setopt($ch, CURLOPT_USERPWD, $credential);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $resp = curl_exec($ch);
        curl_close($ch);

        $json = json_encode($resp);
        $json = json_decode($resp, true);


        return $json;

    }

    public function getBillet($customer, $value, $reference) {
        $ch = curl_init();

        $data = http_build_query([
            'token' => '68D5B81E5DE91E447F04DECDC3888F986B6D63F505499DC33DBF6B53DFA5888B',
            'description' => 'Compra Nº #'. $reference.' do cliente '.$customer->customer_name,
            'amount' => $value,
            'payerName' => $customer->customer_name,
            'payerCpfCnpj' => ($customer->customer_cpf)?$customer->customer_cpf:'321.579.470-51',
            'payerEmail' => $customer->email,
            'reference' => $reference,
            'notifyPayer' => false,
            // 'notificationUrl' => route('notifications.juno.billet')
        ]);

        curl_setopt($ch, CURLOPT_URL, "https://boletobancario.com/boletofacil/integration/api/v1/issue-charge");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $resp = curl_exec($ch);
        curl_close($ch);

        $json = json_encode($resp);
        $json = json_decode($resp, true);
        return $json;
    }

    public function payWithCC($cardData, $cardHash, $orderId, $orderData, $installments) {
        $address = new Address();
        $customer = Auth::user();

        $customerAddress = $address->getFirst($customer->id);

        $creditCardData = $this->cardTokenization($cardHash);

        $data = http_build_query([
            'token' => '68D5B81E5DE91E447F04DECDC3888F986B6D63F505499DC33DBF6B53DFA5888B',
            'paymentTypes' => 'CREDIT_CARD',
            'creditCardId' => $creditCardData['data']['creditCardId'],
            'description' => 'Compra Nº #'. $orderId.' do cliente '.$customer->customer_name,
            'totalAmount' => $orderData->value_total,
            'installments' => $installments,
            'payerName' => $customer->customer_name,
            'payerCpfCnpj' => ($customer->customer_cpf)?$customer->customer_cpf:'321.579.470-51',
            'payerEmail' => $customer->email,
            'reference' => $orderId,
            'billingAddressStreet' => $customerAddress->street,
            'billingAddressNumber' => $customerAddress->number,
            'billingAddressComplement' => $customerAddress->complement,
            'billingAddressNeighborhood' => $customerAddress->neighbourhood,
            'billingAddressCity' => $customerAddress->city,
            'billingAddressState' => $customerAddress->state,
            'billingAddressPostcode' => $customerAddress->zipcode,
            'notifyPayer' => false
            // 'notificationUrl' => route('notifications.juno.billet')
        ]);


        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://sandbox.boletobancario.com/boletofacil/integration/api/v1/issue-charge");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $resp = curl_exec($ch);
        curl_close($ch);

        $json = json_encode($resp);
        $json = json_decode($resp, true);

        if ($json['success'] === true) {
            return true;
        } else {
            throw new Exception($json['errorMessage']);
        }
    }

    private function cardTokenization ($cardHash) {
        $data = http_build_query([
            'token' => '68D5B81E5DE91E447F04DECDC3888F986B6D63F505499DC33DBF6B53DFA5888B',
            'creditCardHash' => $cardHash
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://sandbox.boletobancario.com/boletofacil/integration/api/v1/card-tokenization");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $resp = curl_exec($ch);
        curl_close($ch);

        $json = json_encode($resp);
        $json = json_decode($resp, true);

        if ($json['success'] === true) {
            return $json;
        } else {
            throw new Exception('Erro: '.$json['errorMessage']);
        }
    }

    public function pix() {
        $authorization = $this->getAuthorization();
        $pix_key = $this->getPixKey();
        $data = json_encode(
            [
                'calendario'=>
                [
                    'expiracao' => 7000
                ],
                'devedor' =>
                [
                    'cpf' => 17331825780,
                    'nome' => 'Alison Vitor Bucker'
                ],
                'valor' =>
                [
                    'original' => 10.00
                ],
                'chave' => $pix_key,
                'solicitacaoPagador' => 'Compra de produtos',
            ]
        );
        $header = [
            'Content-Type: application/json',
            'Authorization: Bearer '.$authorization['access_token'],
            'X-Resource-Token: DC7E4CA6A0F6D9F994C9589657F197C40DC15E14981717E2C02C10C7E01DA8BC',
            'X-API-Version: 2'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://sandbox.boletobancario.com/api-integration/pix-api/v2/cob");
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $resp = curl_exec($ch);
        curl_close($ch);

        dd($resp);
    }

    private function getPixKey() {
        return '40c06ef5-069a-4639-adff-bfe6f1a0d383';
    }
}
