<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function kegiatan($id)
    {
        //
        $kegiatans = Kegiatan::where('id_siswa', $id)->get();
        return view('pembimbing.siswa.kegiatan.kegiatan', compact('kegiatans'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function index()
    {
        $kegiatans = Kegiatan::where('id_siswa', Auth::user()->siswa->id)->orderBy('jam_mulai', 'desc')->get();
        
        return view('siswa.kegiatan.index', compact('kegiatans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kegiatan' => 'required|string',
            'dokumentasi' => 'required|image|mimes:jpg,png,jpeg',

        ]);
        $gambar = $request->file('dokumentasi')->store('kegiatan', 'public');

        kegiatan::create([
            'id_siswa' => Auth::user()->siswa->id,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kegiatan' => $request->kegiatan,
            'dokumentasi' => $gambar,

        ]);
        return redirect()->route('siswa.kegiatan.index')->with('succes', 'kegiatan');
    }

    public function create()
    {
        //
        return view('siswa.kegiatan.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(kegiatan $kegiatan)
    {
        return view('siswa.kegiatan.edit', compact('kegiatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kegiatan $kegiatan)
    {


        $request->validate([
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kegiatan' => 'required|string',
            'dokumentasi' => 'nullable|image|mimes:jpg,png,jpeg'
        ]);

        $data = [
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kegiatan' => $request->kegiatan,
        ];

        if ($request->hasFile('dokumentasi')) {
            if ($kegiatan->dokumentasi && storage::disk('public')->exists($kegiatan->dokumentasi)) {
                Storage::disk('public')->delete($kegiatan->dokumentasi);
            }

            $data['dokumentasi'] = $request->file('dokumentasi')->store('kegiatan', 'public');
        }


        $kegiatan->update($data);
        return redirect()->route('siswa.kegiatan.index')->with('succes', 'kegiatan berhasil di tambahkan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(kegiatan $kegiatan)
    {
        $kegiatan->delete();
        return redirect()->route('siswa.kegiatan.index')->with('success', 'kegiatan berhasil didelete');
        //
    }
}
