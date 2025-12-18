<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Papar borang login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:pemohon,admin',
        ]);

        $credentials = $request->only('email', 'password');

        if ($request->role === 'admin') {
            if (Auth::guard('admin')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('tempahan.index');
            }
        } else { // pemohon
            if (Auth::guard('pemohon')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('pemohon.create');
            }
        }

        return back()->withErrors([
            'email' => 'Maklumat log masuk tidak sah untuk peranan yang dipilih.',
        ]);
    }

    // Papar borang daftar
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses daftar
  public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'pemohon', // Default untuk pengguna baru
    ]);

    // ✅ Login automatik untuk pemohon
    Auth::guard('pemohon')->login($user);

    // ✅ Redirect terus ke borang pemohon
    return redirect()->route('login')
        ->with('success', 'Pendaftaran berjaya! Anda telah log masuk sebagai pemohon.');
}


    // Logout
    public function logout(Request $request)
    {
        // Logout ikut guard
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('pemohon')->check()) {
            Auth::guard('pemohon')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
