<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $fillable = [
        'nama',
        'nominal',
        'berlaku_mulai', 
        'is_aktif',     
        'keterangan'
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
        'berlaku_mulai' => 'date',
    ];
}