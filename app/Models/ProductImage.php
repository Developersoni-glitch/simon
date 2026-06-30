<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'product_images';

    protected $fillable = [
        'product_id',
        'image',
        'title',
        'size',
        'sort_order'
    ];

    // Relationship: Image belongs to Product
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}