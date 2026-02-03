<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaAlumni extends Model
{
    protected $table = 'siswa_alumnis';

    protected $fillable = [
        'nama',
        'angkatan',
        'kelas_jurusan',
        'status',
        'keterangan',
    ];
}
