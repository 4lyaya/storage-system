@extends('layouts.auth')
@section('title', 'Login Sistem')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-envelope"></i>
                </span>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
        </div>

        <button type="submit" class="btn btn-dark w-100 mb-3">
            <i class="fas fa-sign-in-alt me-2"></i> Login
        </button>

        <div class="text-center">
            <span class="text-muted">Belum punya akun? </span>
            <a href="{{ route('register') }}" class="auth-link">Daftar disini</a>
        </div>
    </form>
@endsection
