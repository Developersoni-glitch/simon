<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Appointment;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'page_title',
        'slug',
        'image',
        'image_alt',
        'meta_title',
        'meta_description',
        'content',

        'duration',
        'price',

        'status'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}