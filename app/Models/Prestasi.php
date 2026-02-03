<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $fillable = [
        'judul',
        'siswa_alumni',
        'tahun',
        'tingkat',
        'keterangan',
        'status',
    ];
}
