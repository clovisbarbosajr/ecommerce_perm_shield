<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductVariationOption extends Model
{
    use HasFactory;
    protected $table = 'product_variations_options';
    protected $with = ['variation'];

    /**
     * Get the variation that owns the ProductVariationOption
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function variation(): BelongsTo
    {
        return $this->belongsTo(ProductVariation::class, 'id_variation', 'id' );
    }
}
