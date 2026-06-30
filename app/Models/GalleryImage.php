<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    protected $table = 'gallery_images';

    protected $fillable = [
        'category_id',
        'image',
        'reorder_id'
    ];

    // CATEGORY RELATION
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
}