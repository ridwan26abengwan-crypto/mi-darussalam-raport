<?php

namespace App\Http\Controllers;

use App\Models\MadrasahSetting;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->get('authenticated_user')) {
            return redirect()->route('raport.index');
        }

        $setting = MadrasahSetting::first();
        return view('auth.login', compact('setting'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($request->username === 'Ridwan26' && $request->password === 'Ridwan003') {
            $request->session()->regenerate();
            $request->session()->put('authenticated_user', 'Ridwan26');

            return redirect()->intended(route('raport.index'))
                ->with('success', 'Selamat datang kembali, Wali Kelas (Ridwan26)!');
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'Username atau Password salah. Silakan periksa kembali.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('authenticated_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar (Logout).');
    }
}