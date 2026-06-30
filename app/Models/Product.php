<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'status',
        'price',
        'stock'
    ];

    //  Relationship: Product belongs to Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    //  Relationship: Product has many Images
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }
    
}