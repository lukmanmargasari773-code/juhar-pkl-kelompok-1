@extends('layouts.app')

@section('title','dudi')

@section('content')

<section class="section">
    @if(session('success'))
    <div class="alert alert-success small"> {{session('success')}}</div>
    @endif

        @if(session('error'))
    <div class="alert alert-success small"> {{session('error')}}</div>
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
                        <th>nama dudis</th>
                        <th>bidang usaha</th>
                        <th>alamat</th>
                        <th>direk</th>
                        <th>kontak</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dudis as $dudi)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td>{{ $dudi->nama_dudi}}</td>
                        <td>{{ $dudi->bidang_usaha}}</td>
                        <td>{{ $dudi->alamat}}</td>
                        <td>{{ $dudi->direk}}</td>
                        <td>{{ $dudi->kontak}}</td>

                        <td>
                            <a href="{{ route('admin.kelas.edit', $dudi->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{route('admin.kelas.destroy', $dudi->id)}}}" method="post" onsubmit="return ">
                                @csrf
                                @method('delete')
                                <button type="submit">hapus</button></button>

                            </form>
                        </td>
                    </tr>
                    
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</section>

@endsection