<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = $request->login_id;
        $field      = is_numeric($loginInput) ? 'nomer_telepon' : 'username';

        if (Auth::attempt([$field => strtolower($loginInput), 'password' => $request->password])) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            if ($role === 'manager') {
                return redirect()->route('manager.dashboard');
            }
            if ($role === 'kasir') {
                return redirect()->route('kasir.pesanan.index');
            }

            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['login_id' => 'Nomor telepon/username atau password salah.'])
            ->onlyInput('login_id');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'username'      => 'required|string|alpha_dash|min:4|max:30|unique:users,username',
            'nomer_telepon' => 'required|numeric|digits_between:10,15|unique:users,nomer_telepon',
            'password'      => 'required|string|min:6|confirmed',
        ], [
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique'     => 'Username ini sudah digunakan, silakan pilih yang lain.',
        ]);

        $user = User::create([
            'nama'          => $request->nama,
            'username'      => strtolower($request->username),
            'nomer_telepon' => $request->nomer_telepon,
            'password'      => $request->password,
            'role'          => 'pelanggan',
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Pendaftaran berhasil! Selamat datang, ' . $user->nama);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda sudah keluar.');
    }
}