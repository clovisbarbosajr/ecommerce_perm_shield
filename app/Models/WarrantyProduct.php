<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarrantyProduct extends Model
{
    protected $table = 'warranty_products';

    protected $fillable = [
        'warranty_coverage_id',
        'product_id',
        'quantity',
    ];

    /**
     * Get the warranty coverage that owns the warranty product
     */
    public function warrantyCoverage(): BelongsTo
    {
        return $this->belongsTo(WarrantyCoverage::class, 'warranty_coverage_id');
    }

    /**
     * Get the product that owns the warranty product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}

