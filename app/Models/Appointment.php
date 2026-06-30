<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'appointments';

    protected $fillable = [

        'service_id',
        'service_name',

        'patient_name',
        'patient_email',

        'country_code',
        'country',

        'patient_phone',

        'appointment_date',
        'appointment_time',

        'duration',

        'timezone',

        'notes',

        'status',

        'admin_notes',
        'google_sheet_synced',

    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
