<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->with('error', 'Email atau password tidak sesuai.');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', "Selamat datang, {$user->name}.");
        }

        if ($user->account_status !== 'approved') {
            return redirect()->route('penyewa.status')
                ->with('error', 'Akun Anda belum disetujui admin.');
        }

        return redirect()->route('penyewa.dashboard')->with('success', "Selamat datang, {$user->name}.");
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            ...$validated,
            'password' => Hash::make($validated['password']),
            'role' => 'penyewa',
            'account_status' => 'pending',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('penyewa.status')
            ->with('success', 'Pendaftaran berhasil. Akun Anda menunggu verifikasi admin.');
    }

    public function status(Request $request)
    {
        return view('penyewa.status', ['user' => $request->user()]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari aplikasi.');
    }
}
