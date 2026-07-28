@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Logo di pojok kanan atas -->
    <div class="logo-container">
        <img src="{{ asset('assets/images/logo-pn.png') }}" alt="Logo" class="logo">
    </div>

    <!-- Judul di atas form login -->
    <h1 class="app-title">{{ __('APLIKASI PERMOHONAN DAN SALINAN PENETAPAN') }}</h1>

    <!-- Form Login -->
    <div class="form-wrapper">
        <form method="POST" action="{{ route('login') }}" class="login-form">
            @csrf
            <h2 class="login-title">Login</h2>
            <div class="input-box">
                <i class='bx bxs-user'></i>
                <input id="username" type="text" placeholder="Username" name="username">
            </div>
            <div class="input-box">
                <i class='bx bxs-lock-alt'></i>
                <input id="password" type="password" placeholder="Password" name="password">
            </div>
            <div class="remember-forgot-box">
                <label for="remember">
                    <input type="checkbox" id="remember"> Remember me
                </label>
                <a href="{{ route('password.request') }}">Forgot Password?</a>
            </div>
            <button class="login-btn">
                {{ __('Login') }}
            </button>
            <p class="register">
                Don't have an account?
                <a href="{{ route('register') }}">Register</a>
            </p>
        </form>
    </div>
</div>
@endsection
