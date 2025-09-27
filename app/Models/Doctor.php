<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    // Nama tabel (opsional, default: 'doctors')
    protected $table = 'doctors';

    // Field yang bisa diisi mass-assignment
    protected $fillable = [
        'name',
        'specialization',
        'phone',
        'email',
    ];
}
