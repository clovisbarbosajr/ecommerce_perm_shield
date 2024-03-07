<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'product_id',
        'date',
        'invoice_file',
        'certificate_file',
        'quantity',
        'status',
        'observations',
    ];

    /**
     * Get the product associated with the WarrantyCoverage
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'id', 'product_id');
    }
}
