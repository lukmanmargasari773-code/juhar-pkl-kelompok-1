@extends ('layouts.app')

@section('title', 'tambah Dudi')

@section('content')
 <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"></h4>tambah Dudi
            </div>

            <div class="card-body">
                <form action="{{ route('admin.siswa.store') }}" method="post">
                    @csrf
                    <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_dudi">Nama </label>
                            <input type="text" name="name" class="form-control" id="basicInput" placeholder="nama">
                            @error('nama_dudi')
                            <div class="text-danger">{{$massage}}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="bidang_usaha">email</label>
                            <input type="email" name="email" class="form-control" id="basicInput" placeholder="bidang usaha">
                            @error('bidang_usaha')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="direktur">password</label>
                            <input type="password" name="password" class="form-control" id="basicInput" placeholder="direktur">
                            @error('direktur')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="kelas_id">kelas</label>
                            <select name="id_kelas" id="kelas_id" class="form-control">
                        @foreach ($kelas as $k)
                            <option value="{{$k->id}}">{{$k->nama_kelas}}</option>
                        @endforeach
                            </select>
                            @error('kelas_id')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="dudi">dudi</label>
                            <select name="id_dudi" id="dudi" class="form-control">
                        @foreach ($dudi as $d)
                            <option value="{{$d->id}}">{{$d->nama_dudi}}</option>
                        @endforeach
                            </select>
                            @error('dudi')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="pembimbing">pembimbing</label>
                            <select name="id_pembimbing" id="pembimbing" class="form-control">
                        @foreach ($pembimbings as $pembimbing)
                            <option value="{{$pembimbing->id}}">{{$pembimbing->name}}</option>
                        @endforeach
                            </select>
                            @error('pembimbing')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                         <div class="form-group">
                            <label for="jenis_kelamin">jenis kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                            <option value="laki-laki">laki</option>
                            <option value="perempuan">perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="alamat">nis</label>
                            <input type="text" name="nis" class="form-control" id="basicInput" placeholder="nis">
                            @error('alamat')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="tempat">tanggal lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" id="basicInput" placeholder="tanggal_lahir">
                            @error('Update_at')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tempat">tempat lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" id="basicInput" placeholder="tempat_lahir">
                            @error('Update_at')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tempat">alamat</label>
                            <input type="text" name="alamat" class="form-control" id="basicInput" placeholder="alamat">
                            @error('Update_at')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">simpan</button>
                        <a href="{{ route ('admin.dudi.index')}}" class="btn btn secondary">
                </div>
                </form>
            </div>
        </div>
    </section>
@endsection