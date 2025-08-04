@extends('layouts.auth')
@section('title', 'Registrasi Akun')

@section('content')
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-envelope"></i>
                </span>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                    required>
            </div>
        </div>

        <button type="submit" class="btn btn-dark w-100 mb-3">
            <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
        </button>

        <div class="text-center">
            <span class="text-muted">Sudah punya akun? </span>
            <a href="{{ route('login') }}" class="auth-link">Login disini</a>
        </div>
    </form>
@endsection
