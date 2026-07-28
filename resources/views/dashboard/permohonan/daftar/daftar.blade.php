@extends('layouts.dashboard')

@section('breadcrumb')
     <li class="breadcrumb-item">Permohonan</li>
      <li class="breadcrumb-item active">Baru</li>
@endsection

@section('content')

	<div class="row">
         <div class="col-md-12">
              <div class="card">
                  <div class="card-body">
                       <div class="card-title">TAMBAH PERMOHONAN</div>
                       @if(session('success'))
                           <div class="alert alert-success">
                              {{ session('success') }}
                           </div>
                        @endif
                         <form method="POST" action="{{ url('/daftar/create') }}">
                           @csrf
                           <div class="form-group">
                              <label>Nama</label>
                              <input type="text" id="nama" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}">
                           </div>

                           <div class="form-group">
                              <label>Tempat Lahir</label>
                              <input type="text" id="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror" name="tempat_lahir">
                           </div>

                           <div class="form-group">
                              <label>Tanggal Lahir</label>
                              <input type="date" id="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" name="tanggal_lahir">
                           </div>

                           @if(auth()->user()->role == 'user')
                           <div class="form-group">
                              <label>Email</label>
                              <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                    name="email" 
                                    value="{{ old('email', $user->role === 'user' ? $user->email : '') }}" 
                                    placeholder="Isi sesuai email user......." readonly>
                           </div>
                           @endif

                           @if(auth()->user()->role == 'admin' || auth()->user()->role == 'pn')
                           <div class="form-group">
                              <label>Email</label>
                              <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email">
                           </div>
                           @endif

                           <div class="form-group">
                              <label>No Handphone (WhatsApp)</label>
                              <input type="numerical" id="nohp" class="form-control @error('nohp') is-invalid @enderror" name="nohp" required>
                           </div>
                           
                           <div class="form-group">
                              <label>Alamat Tempat Tinggal Saat Ini</label>
                              <input type="text" id="alamat" class="form-control @error('alamat') is-invalid @enderror" name="alamat">
                           </div>
                           

                           <div class="form-group">
                              <label>Pekerjaan</label>
                              <input type="text" id="pekerjaan" class="form-control @error('pekerjaan') is-invalid @enderror" name="pekerjaan">
                           </div>

                           <div class="form-group">
                              <label>Agama</label>
                              <input type="text" id="agama" class="form-control @error('agama') is-invalid @enderror" name="agama">
                           </div>

                           <div class="form-group">
                              <label>Pendidikan</label>
                              <input type="text" id="pendidikan" class="form-control @error('pendidikan') is-invalid @enderror" name="pendidikan">
                           </div>

                           <button type="submit" class="btn btn-success btn-rounded">
                              <i class="mdi mdi-check"></i> Submit
                           </button>
                        
                           </form>
                  </div>
              </div>     
            </div>
            
	</div>

@endsection
