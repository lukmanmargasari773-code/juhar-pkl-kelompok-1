@extends('layouts.app')

@section('absnsi','dudi')

@section('content')

<section class="section">
    @if(session('success'))
    <div class="alert alert-success small"> {{session('success')}}</div>
    @endif
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
              Nama : {{$siswa->user->name}}<br>
              kelas : {{$siswa->kelas->nama_kelas}}<br>
              Dudi : {{$siswa->dudi->nama_dudi}}
            </h5>
           

        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>tanggal</th>
                        <th>jam_masuk</th>
                        <th>jam_pulang</th>
                        <th>status</th>
                        <th>keterangan</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($absensis as $absensi)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td>{{$absensi->tanggal}}</td>
                        <td>{{$absensi->jam_masuk ?? '-'}}</td>
                        <td>{{$absensi->jam_pulang ?? '-'}}</td>
                        <td>{{$absensi->status}}</td>
                        <td>{{$absensi->keterangan ?? '-'}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</section>

@endsection