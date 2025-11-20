<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Dudi;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DasboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();


        if ($user->role === 'admin') {
            $totalkelas = Kelas::count();
            $totalDudi = Dudi::count();
            $totalpembimbing = User::where('role', 'pembimbing')->count();
            $totalsiswa = Siswa::count();


            return view('admin.dashboard', compact([
                'user',
                'totalkelas',
                'totalDudi',
                'totalpembimbing',

                'totalsiswa'
            ]));
        } elseif ($user->role == 'pembimbing') {
            $totalSiswa =siswa::where('id_pembimbing',  Auth::user()->id)->count();
            $totalDudi  =Siswa::where('id_pembimbing',  Auth::user()->id)
            ->distinct('id_dudi')->count();
            return view('pembimbing.dashboard', compact('user', 'totalSiswa', 'totalDudi'));
        } elseif ($user->role == 'siswa') {
            


            $totalkegiatan = Kegiatan::where('id_siswa', Auth::user()->siswa->id)->count();
            $totalabsensi = Absensi::where('id_siswa', Auth::user()->siswa->id)->count();
            return view('siswa.dashboard', compact('user', 'totalkegiatan', 'totalabsensi'));
        } else {
            return view('total kegiatan', compact('user'));
            abort(403, 'role pengguna tidak dikenal.');
        }
    }
}
