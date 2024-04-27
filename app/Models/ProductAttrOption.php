<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttrOption extends Model
{
    protected $table = 'product_attrs_options';

    protected $fillable = [
        'attr_id',
        'title'
    ];

}
