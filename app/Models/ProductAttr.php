<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductAttr extends Model
{
    use HasFactory;

    protected $table = 'product_attrs';
    protected $fillable = [
        'title'
    ];

    /**
     * Get all of the options for the ProductAttr
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function options(): HasMany
    {
        return $this->hasMany(ProductAttrOption::class, 'attr_id', 'id')->orderBy('position', 'asc');
    }
}
