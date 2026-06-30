<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'banner_image';

    protected $fillable = [
        'banner_image',
        'vendor_id',
        'reorder_id'
    ];
}