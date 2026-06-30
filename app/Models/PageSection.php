<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $table = 'page_sections';

    protected $fillable = [
        'page_id',
        'title',
        'description',
        'image',
        'image_position',
        'sort_order'
    ];

    //  Section belongs to Page
    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id', 'id');
    }
}