<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'sku', 'price', 'purchase_price', 'stock', 'category', 'product_category_id', 'image_path'];

    public function category_rel()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }
}
