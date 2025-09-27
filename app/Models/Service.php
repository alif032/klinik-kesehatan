<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // Nama tabel (opsional, default: 'services')
    protected $table = 'services';

    // Field yang bisa diisi mass-assignment
    protected $fillable = [
        'name',
        'description',
        'price',
    ];
}
