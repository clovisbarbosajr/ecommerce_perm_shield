<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Gloudemans\Shoppingcart\Facades\Cart;

class CartM extends Model
{
    public function getCart()
    {
        $product = new Product();

        $content = Cart::content();

        foreach ($content as $key => $value) {
            $content[$key]->productData = $product->getProductsById($content[$key]->id);
        }

        return $content;
    }

    public function addToCart($id_product, $product_name, $qt, $price, $variations)
    {
        Cart::add(['id' => $id_product, 'name' => $product_name, 'qty' => $qt, 'price' => floatval($price), 'options' => $variations]);
    }

    public static function removeToCart($rowId)
    {
        return Cart::remove($rowId);
    }

    public function updateQUantity($rowId, $quantity)
    {
        return Cart::update($rowId, $quantity);
    }

    public function getInfo($rowId)
    {
        return Cart::get($rowId);
    }

    public function destroyCart()
    {
        return Cart::destroy();
    }

    public function getSubtotal()
    {
        return Cart::subtotal(2, ',', '.');
    }
    public function getSubtotalUnformated()
    {
        return Cart::subtotal(2, '.', '');
    }
    public function getTotal()
    {
        return Cart::total(2, ',', '.');
    }

    public function count()
    {
        return Cart::count();
    }

    public function getCartDimentions(){
        $content = Cart::content();
        $product = new Product();

        $height = 0;
        $width = 0;
        $weight = 0;
        $lenght = 0;
        $qty = 0;

        foreach ($content as $key => $value) {
            $productData = $product->getProductsById($content[$key]->id);

            $lenght += 1;
            $weight += $productData->weight;
            $width += $productData->width;
            $height += $productData->height;
            $qty = $content[$key]->qty;
        }

        return [
            'height' => $height,
            'width' => $width,
            'weight' => $weight,
            'lenght' => $lenght,
            'qty' => $qty
        ];
    }
}
