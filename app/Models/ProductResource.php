<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductResource extends Model
{
    use HasFactory;
    protected $table = 'products_resources';

    protected $fillable = [
        'id_product',
        'title',
        'file',
        'uploaded_file',
    ];
}
