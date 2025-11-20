<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\Admin\DudiController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PembimbingController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DasboardController;
use App\Http\Controllers\KegiatanController;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Group;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showloginform'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});



route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    route::get('/dashboard', [DasboardController::class, 'index'])->name('dashboard');
    route::resource('dudi', DudiController::class);
    route::resource('pembimbing', PembimbingController::class);
    route::resource('siswa', SiswaController::class);
    
     Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas']);
    route::post('/logout',[AuthController::class,'logout'])->name('logout');

    
    route::get('/kegiatan',[KegiatanController::class,'kegiatan'])->name('kegiatan');
    route::get('/absensi',[AbsensiController::class,'indexAdmin'])->name('lihat.absensi');

});

Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role:siswa'])->group(function () {
    route::get('/dashboard', [DasboardController::class, 'index'])->name('dashboard');
     route::resource('kegiatan', KegiatanController::class);
     route::resource('absensi',AbsensiController::class);
      route::get('/absensi/pulang/{id}', [AbsensiController::class, 'absensipulang'])->name('absensi.pulang');
     route::get('/profil',[SiswaController::class, 'profilSiswa'])->name('profile');
     route::put('/profil/update',[SiswaController::class, 'profilUpdate'])->name('profile.update');
   
});

Route::prefix('pembimbing')->name('pembimbing.')->middleware(['auth', 'role:pembimbing'])->group(function () {
    route::get('/dashboard', [DasboardController::class, 'index'])->name('dashboard');
    route::get('/siswa', [SiswaController::class, 'siswa'])->name('siswa.index');
     route::get('siswa/kegiatan/{id}', [SiswaController::class, 'SiswaKegiatan'])->name('siswa.kegiatan');
     route::put('siswa/kegiatan/update/{id}', [SiswaController::class, 'siswaKegiatanUpdate'])->name('catatan.kegiatan');
      route::get('siswa/absensi/{id}', [SiswaController::class, 'SiswaAbsensi'])->name('siswa.absensi');



});
