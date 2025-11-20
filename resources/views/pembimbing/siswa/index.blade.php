@extends('layouts.app')

@section('title','siswa')

@section('content')

<section class="section">
    @if(session('success'))
    <div class="alert alert-success small"> {{session('success')}}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger small"> {{session('error')}}</div>
    @endif
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                Data siswa
            </h5>

        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>nama</th>
                        <th>NIS</th>
                        <th>jenis_kelamin</th>
                        <th>kelas</th>
                        <th>dudi</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswas as $siswa)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td>{{ $siswa->user->name}}</td>
                        <td>{{ $siswa->nis}}</td>
                        <td>{{ $siswa->jenis_kelamin}}</td>
                        <td>{{ $siswa->kelas->nama_kelas}}</td>
                        <td>{{ $siswa->dudi->nama_dudi}}</td>

                        <td>
                            <a href="{{ route('pembimbing.siswa.kegiatan', $siswa->id) }}" class="btn btn-primary btn-sm">kegiatan</a>
                            <a href="{{route('pembimbing.siswa.absensi', $siswa->id)}}" class="btn btn-secondary btn-sm">absensi</a>
                            
                        </td>
                    </tr>
                    
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</section>

@endsection