@extends('layouts.dashboard')

@section('breadcrumb')
   <li class="breadcrumb-item">Profil</li>
   <li class="breadcrumb-item active">Edit Profil</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="card-title">Edit Profil</div>
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('update.profil') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="nama">Nama:</label>
                        <input type="text" id="nama" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ $user->nama }}" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $user->email }}" required>
                    </div>

                    <div class="form-group">
                        <label for="nohp">No HP:</label>
                        <input type="text" id="nohp" class="form-control @error('nohp') is-invalid @enderror" name="nohp" value="{{ $user->nohp }}" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat:</label>
                        <input type="text" id="alamat" class="form-control @error('alamat') is-invalid @enderror" name="alamat" value="{{ $user->alamat }}" required>
                    </div>

                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" id="username" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ $user->username }}" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password (kosongkan jika tidak ingin mengubah):</label>
                        <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password">
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password:</label>
                        <input type="password" id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation">
                    </div>

                    <div class="form-group">
                        <label for="fotoprofil">Foto Profil (jpg, jpeg, png):</label>
                        <input type="file" id="fotoprofil" class="form-control @error('fotoprofil') is-invalid @enderror" name="fotoprofil">
                    </div>

                    <button type="submit" class="btn btn-success btn-rounded">
                        <i class="mdi mdi-check"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
