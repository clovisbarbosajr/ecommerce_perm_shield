<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarrantyCoverage extends Model
{
    use HasFactory;
    protected $table = 'warranty_coverages';
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'zipcode',
        'store_name',
        'product_name',
        'date',
        'invoice_file',
        'certificate_file',
        'quantity',
        'status',
        'observations',
    ];
}
