@extends('layouts.app')

@section('title', 'tambah kelas')

@section('content')
<section class="section">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Basic Inputs</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('siswa.kegiatan.update', $kegiatan->id) }}" method="post" enctype="multipart/form-data">
                @csrf @method('put')
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="kegiatan">kegiatan</label>
                            <textarea name="kegiatan" id="kegiatan" rows="3" class="form-control">{{$kegiatan->kegiatan}}</textarea>
                            @error('kegiatan')
                            <div class="text-danger">{{$massage}}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="jam_mulai">jam mulai</label>
                            <input type="datetime-local" value="{{$kegiatan->jam_mulai}}" name="jam_mulai" class="form-control" id="basicInput" placeholder="jam mulai">
                            @error('jam_mulai')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="jam_selesai"> jam_selesai</label>
                            <input type="datetime-local" value="{{$kegiatan->jam_selesai}}" name="jam_selesai" class="form-control" id="basicInput" placeholder="jam_selesai">
                            @error('jam_selesai')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="dokumentasi">dokumentasi</label>
                            <img src="{{ asset('storage/' . $kegiatan->dokumentasi ) }}" alt="" width="100px">
                            <input type="file" name="dokumentasi" class="form-control" id="basicInput" placeholder="dokumentasi">
                            @error('dokumentasi')
                            <div class="text-denger">{{$message}}</div>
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