<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $fillable  = [
        'id_sale',
        'file'
    ];

    public function sendReceipt($id_sale, $file)
    {
        $customer = new Customer();
        $sale = new Sale();
        $upload = new Upload();

        $saleData = $sale::find($id_sale);
        $customerData = $customer::find($saleData->customer_id);

        $directory = $upload->handleUpload($file, 'receipts', $customerData->email.'/'.$id_sale);

        $this->create([
            'id_sale' => $id_sale,
            'file' => $directory
        ]);

        return true;
    }

    public function getAll($id_sale)
    {
        return $this::where('id_sale', $id_sale)
            ->get();
    }
}
