<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dudi extends Model
{
    //

    protected $fillable = [
        'nama_dudi',
        'bidang_usaha',
        'alamat',
        'direktur',
        'pembimbing',
        'kontak',

    ];
    function dudi() {
        return $this->hasMany(Siswa::class, 'id_dudi');
    }
}
