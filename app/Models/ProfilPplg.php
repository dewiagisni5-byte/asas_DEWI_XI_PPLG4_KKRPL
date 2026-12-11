<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPplg extends Model
{
    protected $fillable = [
        'nama_jurusan',
        'nama_sekolah',
        'deskripsi',
        'visi',
        'misi',
    ];
}
