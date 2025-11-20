<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dudi;
use Illuminate\Http\Request;

class DudiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dudis = Dudi::all();
        return view('admin.dudi.index', compact('dudis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.dudi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'nama_dudi' => 'required|unique:dudis,nama_dudi',
            'bidang_usaha' => 'required',
            'direktur' => 'required',
            'kontak' => 'required',
            'alamat' => 'required',
            'pembimbing' => 'required'
        ]);

        Dudi::create([
            'nama_dudi' => $data['nama_dudi'],
            'bidang_usaha' => $data['bidang_usaha'],
            'direktur' => $data['direktur'],
            'kontak' => $data['kontak'],
            'alamat' => $data['alamat'],
            'pembimbing' => $data['pembimbing'],
            
        ]);

        return redirect()->route('admin.dudi.index')->with('success', 'dudi berhasil di tambah.');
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
    public function edit(Dudi  $dudi)
    {
        return view('admin.dudi.edit', compact('dudi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dudi $dudi)
    {
         $data = $request->validate([
            'nama_dudi' => 'required|unique:dudis,nama_dudi,' . $dudi->id,
            'bidang_usaha' => 'required',
            'direktur' => 'required',
            'kontak' => 'required',
            'alamat' => 'required',
            'pembimbing' => 'required'
        ]);

        $dudi->update([
            'nama_dudi' => $data['nama_dudi'],
            'bidang_usaha' => $data['bidang_usaha'],
            'alamat' =>$data['alamat'],
            'nama_pembimbing' => $data['nama_pembimbing'],
             'pembimbing' => $data['pembimbing'],
             'kontak' => $data['kontak'],
            

        ]);
        return redirect()->route('admin.dudi.index')->with('success', 'dudi  berhasil di Diedit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dudi $dudi)
    {
         if($dudi->dudi()->count() > 0) {
            return redirect()->route('admin.kelas.index')->with('error','kelas tidak  bisa dihapus karena masih memiliki siswa.');
    }
        $dudi->delete();
        return redirect()->back();
    }
}
