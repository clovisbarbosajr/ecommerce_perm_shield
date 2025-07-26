<?php

namespace App\Http\Controllers\Admin;

use App\Models\Sale;
use App\Models\Address;
use App\Models\Receipt;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Mail\Sale as MailSale;
use App\Services\PermissionService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_requests_view');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        // Paginação de solicitações de amostras
        // Monta query com relacionamento e filtros
        $query = Sale::with('customer')->orderBy('id', 'desc');
        // Filtro por ID
        if ($request->filled('id')) {
            $query->where('id', $request->query('id'));
        }
        // Filtro por nome do cliente
        if ($request->filled('customer')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('customer_name', 'like', '%'.$request->query('customer').'%');
            });
        }
        // Filtro por status
        if ($request->filled('status')) {
            $query->where('sale_status', $request->query('status'));
        }
        // Pagina mantendo filtros
        $sales = $query->paginate(10)->appends($request->only(['id','customer','status']));
        // Atribui customerData para compatibilidade com a view
        foreach ($sales as $saleItem) {
            $saleItem->customerData = $saleItem->customer;
        }
        return view('admin.sales.index', ['sales' => $sales]);
    }
    public function viewSale(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_requests_view');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $address = new Address();
        $sale = new Sale();
        $customer = new Customer();
        $receipt = new Receipt();

        $saleData = $sale->getSaleData($request->id_sale);

        $data = [
            'addressData' => $address->getAddressData($saleData->customer_address_id),
            'saleData' => $saleData,
            'customerData' => $customer::find($saleData->customer_id),
            'receipts' => $receipt->getAll($saleData->id)
        ];

        return view('admin.sales.sale', $data);
    }

    public function updatePaymentStatus (Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_requests_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $customer = new Customer();
        $sale = new Sale();
        $sale->updatePaymentStatus($request);

        $saleData = $sale->getSaleData($request[0]['idSale']);
        $customerData = $customer::find($saleData->customer_id);

        // Mail::to($customerData->email)
        //     ->send(new MailSale([
        //         'idSale' => $request[0]['idSale'],
        //         'view' => 'mail.order-refreshed',
        //         'customer' => $customerData,
        //         'subject' => "Permshield - O status do pagamento do seu pedido #".$request[0]['idSale'].' foi atualizado!'
        //     ])
        // );
    }
    public function updateShippingCode (Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_requests_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $customer = new Customer();
        $sale = new Sale();
        $sale->updateShippingCode($request);

        $saleData = $sale->getSaleData($request[0]['idSale']);
        $customerData = $customer::find($saleData->customer_id);

        Mail::to($customerData->email)
            ->send(new MailSale([
                'idSale' => $request[0]['idSale'],
                'view' => 'mail.order-refreshed',
                'customer' => $customerData,
                'subject' => "Permshield - We sent your sample #".$request[0]['idSale'].'!'
            ])
        );
    }
    public function updateSaleStatus (Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('samples_requests_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $customer = new Customer();
        $sale = new Sale();
        $sale->updateSaleStatus($request);

        $saleData = $sale->getSaleData($request[0]['idSale']);
        $customerData = $customer::find($saleData->customer_id);

        Mail::to($customerData->email)
            ->send(new MailSale([
                'idSale' => $request[0]['idSale'],
                'view' => 'mail.order-refreshed',
                'customer' => $customerData,
                'subject' => "Permshield - The status of your sample order #".$request[0]['idSale'].' it has been updated!'
            ])
        );
    }

    public function deleteOrder(Request $request)
    {
        $order = Sale::find($request->sale_id);

        if ($order)  $order->delete();

        return redirect()->route('admin.sales.index')->withSuccess('Order deleted successfully!');
    }
}
