<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $fillable = [
        'rm',
        'nama',
        'tgl_lahir'
    ];

    protected $casts = [
        'tgl_lahir' => 'date'
    ];
}
