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
                        <th>jam_mulai</th>
                        <th>jam_selesai</th>
                        <th>action</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($kegiatans as $kegiatan)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td>{{\Carbon\Carbon::parse($kegiatan->jam_mulai)->translatedFormat('d F Y')}}</td>
                        <td>{{\Carbon\Carbon::parse($kegiatan->jam_mulai)->translatedFormat('H:i:s')}}</td>
                        <td>{{\Carbon\Carbon::parse($kegiatan->jam_selesai)->translatedFormat('H:i:s')}}</td>
                        <td>

                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailKegiatan{{$kegiatan->id}}">
                            Detail
                        </button>

                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#catatanPembimbing{{$kegiatan->id}}">
                            Catatan
                        </button>
                        </td>
                    </tr>
                    <div class="modal fade" id="detailKegiatan{{$kegiatan->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Kegiatan</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="kegiatan">kegiatan</label>
                                                <textarea name="kegiatan" readonly id="kegiatan" rows="3" class="form-control">{{$kegiatan->kegiatan}}</textarea>
                                                @error('kegiatan')
                                                <div class="text-danger">{{$massage}}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="kegiatan">catatan pembimbing</label>
                                                <textarea name="kegiatan" readonly id="kegiatan" rows="3" class="form-control">{{$kegiatan->catatan_pembimbing}}</textarea>
                                                @error('kegiatan')
                                                <div class="text-danger">{{$massage}}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="jam_mulai">jam mulai</label>
                                                <input type="datetime-local" readonly value="{{$kegiatan->jam_mulai}}" name="jam_mulai" class="form-control" id="basicInput" placeholder="jam mulai">
                                                @error('jam_mulai')
                                                <div class="text-denger">{{$massage}}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="jam_selesai"> jam_selesai</label>
                                                <input type="datetime-local" readonly value="{{$kegiatan->jam_selesai}}" name="jam_selesai" class="form-control" id="basicInput" placeholder="jam_selesai">
                                                @error('jam_selesai')
                                                <div class="text-denger">{{$massage}}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="dokumentasi">dokumentasi</label>
                                                <img src="{{ asset('storage/' . $kegiatan->dokumentasi ) }}" alt="" width="100px" readonly>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="catatanPembimbing{{$kegiatan->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Catatan Pembimbing</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{route('pembimbing.catatan.kegiatan', $kegiatan->id )}}" method="post"></form>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">simpan</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
                                </div>

                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</section>

@endsection