<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Upload extends Model
{
    public function handleUpload($file, $to, $slug = null, $id_product = null)
    {
        $productImage = new ProductImage();

        if ($file) {
            $path = $this->genPath($to, $slug);

            $fullDir = Storage::disk('public')->put($path, $file, 'public');
            if ($to == 'products') {
                $productImage->saveImage($id_product, $fullDir);
            } elseif ($to == 'receipts') {
                return $fullDir;
            } else {
                return $fullDir;
            }

        } else {
            throw new Exception("É necessário uma imagem");
        }
    }

    private function genPath($to, $slug)
    {
        switch ($to) {
            case ('products'):
                $patch = 'products/'.$slug;
                break;
            case('receipts'):
                $patch = 'receipts/'.$slug;
                break;
            default:
                $patch = $to.'/'.$slug;
                break;
        }

        return $patch;
    }
}
