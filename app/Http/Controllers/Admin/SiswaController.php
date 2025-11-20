<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Dudi;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswas = Siswa::with(['user', 'pembimbing', 'kelas', 'dudi',])->get();
        return view('admin.siswa.index', compact('siswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::all();
        $dudi = Dudi::all();
        $pembimbings = User::where('role', 'pembimbing')->get();
        return view('admin.siswa.create', compact('kelas', 'dudi', 'pembimbings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',

            'nis' => 'required| unique:siswas,nis',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'tanggal_lahir' => 'required',
            'tempat_lahir' => 'required',
            'id_kelas' => 'required',
            'id_dudi' => 'required',
            'id_pembimbing' => 'required',
            'alamat' => 'required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'siswa'

        ]);

        Siswa::create([
            'id_user' => $user->id,
            'nis' => $request->nis,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'id_kelas' => $request->id_kelas,
            'id_dudi' => $request->id_dudi,
            'jenis_kelamin' => $request->jenis_kelamin,
            'id_pembimbing' => $request->id_pembimbing,
            'alamat' => $request->alamat,
        ]);
        return redirect()->route('admin.siswa.index')->with('success', 'siswa  berhasil ditambahkan.');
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
    public function edit(Siswa $siswa)
    {
        $kelas = kelas::all();
        $dudi = dudi::all();
        $pembimbings = user::where('role', 'pembimbing')->get();
        return view('admin.siswa.edit', compact('kelas', 'siswa', 'dudi', 'pembimbings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        $user = User::findOrFail($siswa->id_user);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable',

            'nis' => 'required|unique:siswas,nis,' . $siswa->id,
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required',
            'tempat_lahir' => 'required',
            'id_kelas' => 'required',
            'id_dudi' => 'required',
            'id_pembimbing' => 'required',
            'alamat' => 'required',
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password'  => $user->password,
        ]);

        $user->save();

        $siswa->update([
            'id_kelas' => $request->id_kelas,
            'id_dudi' => $request->id_dudi,
            'id_pembimbing' => $request->id_pembimbing,
            'nis' => $request->nis,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.siswa.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa, User $user)
    {
        //
        if ($siswa->id_user) {
            $kegiatans = Kegiatan::where('id_siswa', $siswa->id)->get();
            foreach ($kegiatans as $kegiatan) {
                if ($kegiatan->dokumentasi) {
                    storage::disk('public')->delete($kegiatan->dokumentasi);
                }
            }
            if ($siswa->foto) {
                storage::disk('public')->delete($siswa->foto);
            }
            $user = User::find($siswa->id_user);
            if ($user) $user->delete();
        }
        $siswa->delete();
        return redirect()->route('admin.siswa.index')->with('success', 'pembimbing berhasil di delete.');
    }

    public function profilSiswa()
    {
        $siswa = Siswa::where('id_user', Auth::user()->id)->first();
        return view('siswa.profil.index', compact('siswa'));
    }

    public function profilUpdate(request $request)
    {
        $user = Auth::user();
        $siswa = $user->siswa;

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',

            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg',


        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $dataUser = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $user->password
        ];
        $dataSiswa = [

            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
        ];

        if ($request->hasFile('foto')) {
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $dataSiswa['foto'] = $request->file('foto')->store('profile', 'public');
        }
        $user->update($dataUser);
        $siswa->update($dataSiswa);

        return redirect()->back()->with('success', ' biodata Berhasil delete.');
    }
    public function siswa()
    {
        $siswas = Siswa::where('id_pembimbing', Auth::user()->id)->get();

        return view('pembimbing.siswa.index', compact('siswas'));
    }
    public function SiswaKegiatan($id)
    {
        $siswaId = siswa::where('id', $id)->where('id_pembimbing', Auth::user()->id)->first();

        if (!$siswaId) {
            abort('403', 'Anda tidak memiliki akses untuk melihat kegiatan siswa ini.');
        }
        $siswa = Siswa::findOrFail($id);
        $kegiatans = Kegiatan::where('id_siswa', $siswa->id_siswa)->orderBy('jam_mulai', 'desc')->get();
        return view('pembimbing.siswa.kegiatan.kegiatan', compact('siswa', 'kegiatans'));
    }

    public function siswaKegiatanUpdate(Request $request, $id)
    {
        $kegiatan = kegiatan::find($id);

        $request->validate([
            'catatan_pembimbing' => 'required'
        ]);

        $kegiatan->update([
            'catatan_pembimbing' => $request->catatan_pembimbing,
        ]);
        return back()->with('success', 'catatan berhasil ditambahkan.');
    }

    public function siswaAbsensi($id)
    {
        $siswaId = siswa::where('id', $id)->where('id_pembimbing', Auth::user()->id)->first();

        if (!$siswaId) {
            abort('403', 'Anda tidak memiliki akses untuk melihat absensi siswa ini.');
        }
        $siswa = Siswa::findOrFail($id);
        $absensis = Absensi::where('id_siswa', $id)->get();
        return view('pembimbing.siswa.absensi', compact('siswa', 'absensis'));
    }
}
