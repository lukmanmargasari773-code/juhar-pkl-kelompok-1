@extends ('layouts.app')

@section('title', 'tambah kegiatan')

@section('content')
<section class="section">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title"></h4>tambah kegiatan
        </div>

        <div class="card-body">
            <form action="{{ route('siswa.kegiatan.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="kegiatan">kegiatan</label>
                            <textarea name="kegiatan" id="kegiatan" rows="3" class="form-control"></textarea>
                            @error('kegiatan')
                            <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="jam_mulai">jam mulai</label>
                            <input type="datetime-local" name="jam_mulai" class="form-control" id="basicInput" placeholder="jam mulai">
                            @error('jam_mulai')
                            <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="jam_selesai"> jam_selesai</label>
                            <input type="datetime-local" name="jam_selesai" class="form-control" id="basicInput" placeholder="jam_selesai">
                            @error('jam_selesai')
                            <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="dokumentasi">dokumentasi</label>
                            <input type="file" name="dokumentasi" class="form-control" id="basicInput" placeholder="dokumentasi">
                            @error('dokumentasi')
                            <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">simpan</button>
                        <a href="{{ route ('siswa.kegiatan.index')}}" class="btn btn secondary">
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>


@endsection