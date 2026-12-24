<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /** Tampilkan halaman login */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    /** Proses login */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Status is part of the authentication query so inactive accounts never
        // receive an authenticated session.
        $loginCredentials = $credentials + ['status' => 'active'];

        if (!Auth::attempt($loginCredentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email/password salah atau akun tidak aktif.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return $this->redirectByRole(Auth::user()->role);
    }

    /** Logout */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /** Helper: redirect berdasarkan role */
    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('guru.dashboard'),
            'student' => redirect()->route('murid.dashboard'),
            default   => redirect()->route('login'),
        };
    }
}
