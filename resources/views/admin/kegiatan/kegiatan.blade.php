@extends('layouts.app')

@section('title','dudi')

@section('content')

<section class="section">
    @if(session('success'))
        <div class="alert alert-success small"> {{session('success')}}</div>
    @endif
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                Data Dudi
            </h5>
            <a href="{{route('admin.dudi.create')}}" class="btn btn-primary">Tambah</a>

        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>nama siswa</th>
                        <th>kegiatan</th>
                        <th>waktu kegiatan</th>
                        <th>keterangan</th>
                        <th>catatan</th> 
                        <th>dokumentasi</th>
                        
                    </tr>
                </thead>
                <tbody>
                   @foreach($kegiatans as $kegiatan)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td>{{ $kegiatan->siswa->user->nama}}</td>
                        <td>{{ $data->jam_mulai}}-{{$data->jam_selesai}}</td>
                        <td>{{ $dudi->keterangan}}</td>
                        <td>{{ $dudi->catatan_pembimbing}}</td>
                        <td>{{ $dudi->dokumentasi}}</td>
                       
                    </tr>

                    
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</section>

@endsection