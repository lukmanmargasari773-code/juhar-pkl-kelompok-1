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
                Data Pembimbing
            </h5>
            <a href="{{route('admin.siswa.create')}}" class="btn btn-primary">Tambah</a>

        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>nama</th>
                        <th>Email</th>
                        <th>role</th>
                        <th>aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswas as $data)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td>{{ $data->user->name}}</td>
                        <td>{{ $data->user->email}}</td>
                        <td>{{ $data->user->role}}</td>

                        <td>
                            <a href="{{ route('admin.pembimbing.edit', $data->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{route('admin.siswa.destroy', $data->id) }}" method="post" onsubmit="return ">
                                @csrf
                                @method('delete')
                                <button type="submit">hapus</button>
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