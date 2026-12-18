<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category_id',
        'brand',
        'size',
        'condition',
        'purchase_price',
        'selling_price',
        'stock',
        'photo',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
