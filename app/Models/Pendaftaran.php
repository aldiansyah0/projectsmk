<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'syarat',
        'alur',
        'link_form',
        'status',
    ];
}
