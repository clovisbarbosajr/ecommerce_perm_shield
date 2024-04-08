<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSpec extends Model
{
    use HasFactory;
    protected $table = 'products_specs';
    protected $fillable = ['id_product', 'value', 'key'];
}
