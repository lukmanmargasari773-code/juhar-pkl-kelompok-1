@extends ('layouts.app')

@section('title', 'tambah Dudi')

@section('content')
 <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"></h4>tambah Dudi
            </div>

            <div class="card-body">
                <form action="{{ route('admin.pembimbing.store') }}" method="post">
                    @csrf
                    <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" name="name" class="name" id="basicInput" placeholder="name">
                            @error('name')
                            <div class="text-danger">{{$massage}}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">email</label>
                            <input type="email" name="email" class="email" id="basicInput" placeholder="email">
                            @error('Email')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password">password</label>
                            <input type="password" name="password" class="password" id="basicInput" placeholder="password">
                            @error('Password')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="role">role</label>
                            <input type="text" value="pembimbing" name="role" class="role" id="basicInput" readonly>
                            @error('role')
                            <div class="text-denger">{{$massage}}</div>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary">simpan</button>
                        <a href="{{ route ('admin.pembimbing.index')}}" class="btn btn secondary">
                </div>
                </form>
            </div>
        </div>
    </section>
@endsection