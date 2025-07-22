<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleProduct extends Model
{
    protected $table = 'sales_products';
    protected $fillable = [
        'sale_id',
        'product_id',
        'product_value_unit',
        'product_value_subtotal',
        'product_qt',
        'product_variations'
    ];

    public function insertProductInSale($id_sale, $product)
    {
        $this->variationsToSave($product->options);

        return $this::create([
            'sale_id' => $id_sale,
            'product_id' => $product->id,
            'product_value_unit' => $product->price,
            'product_value_subtotal' => ($product->price * $product->qty),
            'product_qt' => $product->qty,
            'product_variations' => $this->variationsToSave($product->options)
        ]);
    }

    public function getProductsFromSale($id_sale)
    {
        $product = new Product();
        $saleProducts = $this::where('sale_id', $id_sale)
            ->get();

        for ($q=0;$q<count($saleProducts);$q++) {
            // Permite buscar produtos mesmo excluídos ou arquivados
            $saleProducts[$q]['productData'] = $product->getProductsById($saleProducts[$q]->product_id, true, true);
        }

        return $saleProducts;
    }

    private function variationsToSave($variations) {
        $variationsFormated = [];

        foreach ($variations as $vTitle => $vValue) {

            $variationsFormated[] = $vTitle.' : '.$vValue.'<br>';
        }

        return json_encode($variationsFormated);
    }
}
