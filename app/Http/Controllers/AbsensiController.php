<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $absensis = Absensi::where('id_siswa', Auth::user()->siswa->id)->get();
        return view('siswa.absensi.index', compact('absensis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'status' => 'required',
            'keterangan' => 'required_if:status,izin,sakit,libur'

        ]);
        $today = Carbon::today();

        if (Absensi::where('id_siswa', Auth::user()->siswa->id)->where('tanggal', $today)->exists()) {
            return back()->with('error', 'siswa sudah absen hari ini.');
        }

        $lastAbsensi = Absensi::where('id_siswa', Auth::user()->siswa->id)
            ->orderBy('tanggal', 'desc')
            ->first();

        if ($lastAbsensi) {
            $nextDate = Carbon::parse($lastAbsensi->tanggal)->addDay();
            while ($nextDate->lt($today)) {
                if (!in_array($nextDate->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY])) {
                    Absensi::create([
                        'id_siswa' => Auth::user()->siswa->id,
                        'tanggal' => $nextDate->toDateString(),
                        'status' => 'alpha',
                        'keterangan' => 'Tidak melakukan absensi'
                    ]);
                }

                $nextDate->addDay();
            }
        }
        Absensi::create([
            'id_siswa' => Auth::user()->siswa->id,
            'tanggal' => $today,
            'jam_masuk' => $request->status == 'hadir' ? now()->format('H:i:s') : null,
            'status' => $request->status,
            'keterangan' => $request->status == 'hadir' ? null : $request->keterangan,
        ]);
        return back()->with('success', 'absensi masuk berhasil.');
    }

    public function absensipulang($id) {
        $absensi =absensi::findOrFail($id);

        if ($absensi->status != 'hadir') {
            return back()->with('error','abses pulang hanya untuk  siswa yang hadir');

        }
        if ($absensi->jam_pulang !== null) {
            return back()->with('error','sudah absesn pulang sebelumnya');

        }
        $absensi->update([
            'jam_pulang' => now()->format('H:i:s')
        ]);
         return back()->with('success','absen pulang berhasil.');
  }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
