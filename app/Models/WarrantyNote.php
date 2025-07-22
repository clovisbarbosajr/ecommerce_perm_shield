<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyNote extends Model
{
    protected $table = 'warranty_notes';
    protected $fillable = [
        'warranty_id',
        'text',
        'attachment',
    ];

    public function warranty()
    {
        return $this->belongsTo(WarrantyCoverage::class, 'warranty_id');
    }
}
