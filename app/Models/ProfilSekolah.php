<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    protected $table = 'profil_sekolahs';

    protected $fillable = [
        'nama',
        'sejarah',
        'visi',
        'misi',
        'logo',
        'akreditasi',
    ];
}
