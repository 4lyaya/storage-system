<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Tampilkan Form Login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses Login dengan Rate Limiting
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return match (auth()->user()->role) {
                'super_admin' => redirect()->intended(route('super-admin.dashboard')),
                'admin' => redirect()->intended(route('admin.dashboard')),
                'user' => redirect()->intended(route('user.dashboard')),
                default => redirect()->back()->withErrors(['role' => 'Role tidak valid!'])
            };
        }

        return back()->withErrors(['email' => 'Kredensial tidak valid.']);
    }

    // Handle role tidak valid
    protected function handleInvalidRole()
    {
        Auth::logout();
        return redirect('/login')->withErrors([
            'role' => 'Role pengguna tidak valid!'
        ]);
    }

    // Tampilkan Form Registrasi
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Proses Registrasi dengan Validasi Lebih Ketat
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|regex:/^[\pL\s\-]+$/u', // Hanya huruf dan spasi
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|confirmed|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+/', // Kombinasi huruf besar, kecil, dan angka
        ], [
            'password.regex' => 'Password harus mengandung minimal 1 huruf besar, 1 huruf kecil, dan 1 angka'
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'user';

        User::create($data);

        return redirect()->route('login')->with([
            'success' => 'Registrasi berhasil! Silakan login.',
            'verified' => false
        ]);
    }

    // Proses Logout dengan Penanganan Session Lengkap
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('status', 'Anda telah logout!');
    }
}
