<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
        'date',
        'invoice_file',
        'certificate_file',
        'status',
        'observations',
    ];

    /**
     * Get the products associated with the WarrantyCoverage
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'warranty_products', 'warranty_coverage_id', 'product_id')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }

    /**
     * Get the warranty products pivot records
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function warrantyProducts(): HasMany
    {
        return $this->hasMany(WarrantyProduct::class, 'warranty_coverage_id');
    }

    /**
     * Attach products to warranty with quantities
     *
     * @param array $products Array of product IDs with quantities
     * @return void
     */
    public function attachProducts(array $products): void
    {
        $attachData = [];
        foreach ($products as $product) {
            if (isset($product['product_id']) && isset($product['quantity'])) {
                $attachData[$product['product_id']] = ['quantity' => $product['quantity']];
            }
        }

        if (!empty($attachData)) {
            $this->products()->attach($attachData);
        }
    }

    /**
     * Sync products for warranty (replace existing ones)
     *
     * @param array $products Array of product IDs with quantities
     * @return void
     */
    public function syncProducts(array $products): void
    {
        $syncData = [];
        foreach ($products as $product) {
            if (isset($product['product_id']) && isset($product['quantity'])) {
                $syncData[$product['product_id']] = ['quantity' => $product['quantity']];
            }
        }

        $this->products()->sync($syncData);
    }

    /**
     * Get the first product (for backward compatibility)
     *
     * @return Product|null
     */
    public function getFirstProduct()
    {
        return $this->products()->first();
    }

    /**
     * Get total quantity of all products
     *
     * @return int
     */
    public function getTotalQuantity(): int
    {
        return $this->warrantyProducts()->sum('quantity');
    }
}
