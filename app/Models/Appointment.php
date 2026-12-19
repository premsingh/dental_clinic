<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_name',
        'patient_phone',
        'patient_email',
        'service_id',
        'doctor_id',
        'preferred_date',
        'preferred_time',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
        ];
    }

    public function service()
    {
        return $this->belongsTo(ContentItem::class, 'service_id');
    }

    public function doctor()
    {
        return $this->belongsTo(ContentItem::class, 'doctor_id');
    }
}
