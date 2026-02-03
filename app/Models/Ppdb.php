<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ppdb extends Model
{
       use HasFactory;

    protected $fillable = [
        'nama',
        'asal_sekolah',
        'jurusan_pilihan',
        'no_hp',
    ];
}
