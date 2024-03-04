<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $table = 'products_resources';
    protected $filable = [
        'id_product', 'title', 'file'
    ];
}
