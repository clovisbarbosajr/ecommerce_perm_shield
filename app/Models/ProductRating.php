<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductRating extends Model
{
    protected $table = 'products_ratings';
    protected $fillable = [
        'id_product',
        'id_customer',
        'stars',
        'title',
        'description'
    ];

    /**
     * Get the customer that owns the ProductRating
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class,'id_customer', 'id');
    }
}
