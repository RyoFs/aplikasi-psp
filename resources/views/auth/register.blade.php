@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Logo di pojok kanan atas -->
    <div class="logo-container">
        <img src="{{ asset('assets/images/logo-pn.png') }}" alt="Logo" class="logo">
    </div>

    <!-- Judul di atas form registrasi -->
    <h1 class="app-title">{{ __('APLIKASI PERMOHONAN DAN SALINAN PENETAPAN') }}</h1>

    <!-- Form Registrasi -->
    <div class="form-wrapper">
        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="register-form">
            @csrf
            <h2 class="register-title">Register</h2>

            <div class="input-box">
                <i class='bx bxs-user'></i>
                <input id="nama" type="text" placeholder="Nama" name="nama" value="{{ old('nama') }}" required>
            </div>
            <div class="input-box">
                <i class='bx bxs-envelope'></i>
                <input id="email" type="email" placeholder="Email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="input-box">
                <i class='bx bxs-phone'></i>
                <input id="nohp" type="text" placeholder="Nomor HP" name="nohp" value="{{ old('nohp') }}" required>
            </div>
            <div class="input-box">
                <i class='bx bxs-map'></i>
                <input id="alamat" type="text" placeholder="Alamat" name="alamat" value="{{ old('alamat') }}" required>
            </div>
            <div class="input-box">
                <i class='bx bxs-user-circle'></i>
                <input id="username" type="text" placeholder="Username" name="username" value="{{ old('username') }}" required>
            </div>
            <div class="input-box">
                <i class='bx bxs-lock-alt'></i>
                <input id="password" type="password" placeholder="Password" name="password" required>
            </div>
            <div class="input-box">
                <i class='bx bxs-lock'></i>
                <input id="password-confirm" type="password" placeholder="Confirm Password" name="password_confirmation" required>
            </div>
            <div class="input-box">
                <i class='bx bxs-image'></i>
                <input id="fotoprofil" type="file" name="fotoprofil">
            </div>

            <button class="register-btn">
                {{ __('Register') }}
            </button>
            <p class="register">
                Already have an account?
                <a href="{{ route('login') }}">Login</a>
            </p>
        </form>
    </div>
</div>
@endsection
