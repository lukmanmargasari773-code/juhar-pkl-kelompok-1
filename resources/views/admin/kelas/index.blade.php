@extends('layouts.app')

@section('title','kelas')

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
                Data kelas
            </h5>
            <a href="{{route('admin.kelas.create')}}" class="btn btn-primary">Tambah</a>

        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>nama</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                   @foreach($kelas as $item)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td>{{ $item->nama_kelas}}</td>
                        <td>
                            <a href="{{ route('admin.kelas.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{route('admin.kelas.destroy', $item->id)}}" method="post" onsubmit="return ">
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