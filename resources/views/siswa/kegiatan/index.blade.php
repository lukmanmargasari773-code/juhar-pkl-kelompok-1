@extends('layouts.app')

@section('title','kegiatan')

@section('content')

<section class="section">
    @if(session('success'))
    <div class="alert alert-success small"> {{session('success')}}</div>
    @endif
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                kegiatan
            </h5>
            <a href="{{route('siswa.kegiatan.create')}}" class="btn btn-primary">kegiatan</a>

        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>nama siswa</th>
                        <th>jam mulai</th>
                        <th>jam selesai</th>
                        <th>aksi</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($kegiatans as $kegiatan)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td>{{ $kegiatan->siswa->user->name}}</td>
                        <td>{{ $kegiatan->jam_mulai}}</td>
                        <td>{{$kegiatan->jam_selesai}}</td>
                        <td class="d-flex gap-3">
                            <a href="{{ route('siswa.kegiatan.edit', $kegiatan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{route('siswa.kegiatan.destroy', $kegiatan->id)}}}" method="post" onsubmit="return ">
                                @csrf
                                @method('delete')
                                <button type="submit " class=" btn-sm bnt-denger">hapus</button>

                            </form>
                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailKegiatan{{$kegiatan->id}}">
                                Detail
                            </button>
                        </td>
                    </tr>
                    <!-- Modal -->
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
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</section>

@endsection