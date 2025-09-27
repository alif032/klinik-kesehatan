<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
    'user_id',
    'doctor_id',
    'complaint',
    'appointment_time',
    'status',
];


    // Relasi ke User (banyak appointment dimiliki satu user)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Doctor (banyak appointment dimiliki satu doctor)
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    // Relasi ke Service (banyak appointment terkait satu service)
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
