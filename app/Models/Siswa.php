<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    //

    protected $fillable = [
        'id_user',
        'id_dudi',
        'id_kelas',
        'id_pembimbing',
        'nis',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'foto',
        
    ];

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_siswa');
    }
    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'id_siswa');
    }
     public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
     public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }
    
     public function dudi()
    {
        return $this->belongsTo(Dudi::class, 'id_dudi');
    }
    
     public function pembimbing()
    {
        return $this->belongsTo(User::class, 'id_pembimbing');
    }
}
