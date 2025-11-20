@extends('layouts.app')

@section('absensi','kegiatan')

@section('content')

<section class="section">
    @if(session('success'))
    <div class="alert alert-success small"> {{session('success')}}</div>
    @endif
    <div class="card">
    @if(session('error'))
    <div class="alert alert-danger small"> {{session('error')}}</div>
    @endif
    <div class="card">
    @if($errors->any())
    <div class="alert alert-danger small"> {{$errors->first()}}</div>
    @endif
    <div class="card">




        <div class="card-header">
            <h5 class="card-title">
                Absensi
            </h5>
            <form action="{{route('siswa.absensi.store')}}" method="post">
                @csrf

                <div class="row">
                    <div class="col-3">
                        <div class="form-group">
                            <label for="status" class="form-slect">status</label>
                            <select class="form-control" name="status" id="status">
                                <option value="hadir">hadir</option>
                                <option value="izin">izin</option>
                                <option value="sakit">sakit</option>
                                <option value="libur">libur</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-3">
                        <div class="form-group">
                            <label for="">keterangan</label>
                            <input class="form-control" type="text" name="keterangan" id="keterangan" disabled>
                        </div>
                    </div>
                    <div class="col-3">
                        <button type="submit" class="btn btn-danger mt-4">Submit</button>
                    </div>
                </div>
            </form>

        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>nama siswa</th>
                        <th>tanggal</th>
                        <th>jam masuk</th>
                        <th>jam selesai</th>
                        <th>status</th>
                        <th>keterangan</th>
                        <th>action</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($absensis as $absensi)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td>{{ $absensi->siswa->user->name}}</td>
                        <td>{{ $absensi->tanggal ??'-'}}</td>
                        <td>{{$absensi->jam_masuk ??'-'}}</td>
                        <td>{{$absensi->jam_pulang ??'-'}}</td>
                        <td>{{$absensi->status ??'-'}}</td>
                        <td>{{$absensi->keterangan ??'-'}}</td>
                        <td>
                           @if($absensi->status == 'hadir' && $absensi->jam_pulang == null)
                           <a href="{{ route('siswa.absensi.pulang', $absensi->id) }}">pulang</a>
                           @elseif ($absensi->jam_pulang)
                           <span>Sudah Pulang</span>
                           @else
                           <span>Tidak Hadir</span>
                           @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</section>

<script>
    document.getElementById('status').addEventListener('change', function() {
        document.getElementById('keterangan').disabled = (this.value === 'hadir');
    });
</script>
@endsection
