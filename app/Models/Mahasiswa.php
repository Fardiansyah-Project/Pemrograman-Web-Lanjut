<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas';
    protected $fillable = [
        'id',
        'nim_mhs',
        'prodi',
        'semester',
        'email',
        'no_hp'
    ];
}
