@extends('layouts.app')

@section('title', 'tambah kelas')

@section('content')
 <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Basic Inputs</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="post">
                    @csrf 
                    @method('PUT')
                    <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_kelas">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control" id="basicInput" value="{{old('nama_kelas', $kelas->nama_kelas) }}">
                            @error('nama_kelas')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">simpan</button>
                        <a href="{{ route ('admin.kelas.index')}}" class="btn btn secondary">

                    </div>
                </div>
                </form>
            </div>
        </div>
    </section>
@endsection