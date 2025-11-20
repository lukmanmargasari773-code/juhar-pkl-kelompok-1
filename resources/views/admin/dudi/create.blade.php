@extends ('layouts.app')

@section('title', 'tambah Dudi')

@section('content')
 <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"></h4>tambah Dudi
            </div>

            <div class="card-body">
                <form action="{{ route('admin.dudi.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_dudi">Nama Dudi</label>
                            <input type="text" name="nama_dudi" class="form-control" id="basicInput" placeholder="nama dudi">
                            @error('nama_dudi')
                            <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="bidang_usaha">Bidang Usaha</label>
                            <input type="text" name="bidang_usaha" class="form-control" id="basicInput" placeholder="bidang usaha">
                            @error('bidang_usaha')
                            <div class="text-denger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="direktur">Direktur</label>
                            <input type="text" name="direktur" class="form-control" id="basicInput" placeholder="direktur">
                            @error('direktur')
                            <div class="text-denger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="kontak">Kontak</label>
                            <input type="text" name="kontak" class="form-control" id="basicInput" placeholder="kontak">
                            @error('Kontak')
                            <div class="text-denger">{{$message}}</div>
                            @enderror
                        </div><div class="form-group">
                            <label for="alamat">alamat</label>
                            <input type="text" name="alamat" class="form-control" id="basicInput" placeholder="alamat">
                            @error('alamat')
                            <div class="text-denger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="pembimbing">Pembimbing</label>
                            <input type="text" name="pembimbing" class="form-control" id="basicInput" placeholder="pembimbing">
                            @error('Update_at')
                            <div class="text-denger">{{$message}}</div>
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