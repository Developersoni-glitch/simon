<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status'
    ];

    //  Relationship: Category has many Products
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
    public function galleryImages()
{
    return $this->hasMany(
        GalleryImage::class,
        'category_id',
        'id'
    );
}
}