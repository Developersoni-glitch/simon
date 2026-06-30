<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $table = 'pages';

    protected $fillable = [
        'title',
        'slug',
        'type',
        'meta_title',
        'meta_description',
        'status'
    ];

    //  Page has many sections
    public function sections()
    {
        return $this->hasMany(PageSection::class, 'page_id', 'id')
                    ->orderBy('sort_order', 'asc');
    }
}