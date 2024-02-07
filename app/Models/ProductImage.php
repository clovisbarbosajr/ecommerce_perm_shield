<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = [
        'id_product',
        'position',
        'file'
    ];

    public function saveImage($id_product, $path)
    {
        return $this::create([
            'id_product' => $id_product,
            'position' => 1,
            'file' => $path
        ]);
    }

    public function delImage($id_image)
    {
        $image = $this::find($id_image);
        $image->delete();
    }
}
