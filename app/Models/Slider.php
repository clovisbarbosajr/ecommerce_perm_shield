<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'small_text', 'big_text', 'action', 'target', 'button_text', 'image', 'position'
    ];
}
