<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    //
   protected $fillable = [
        'nama_kelas'
    ];

    function siswas() {
        return $this->hasmany(siswa::class, 'id_kelas');
    }

}
