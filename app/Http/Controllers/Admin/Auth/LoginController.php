<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Cek Kredensial & Status Akun
        // Kita mencoba login, sekaligus mengecek apakah status_akun = 'active'
        // Sesuai skema database Anda: $table->enum('status_akun', ['active', 'inactive', 'blocked'])
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'status_akun' => 'active'], $request->remember)) {

            $request->session()->regenerate();

            // Redirect ke Dashboard jika sukses
            return redirect()->intended('admin/dashboard');
        }

        // 3. Jika Gagal (Password salah atau Status tidak active)
        return back()->withErrors([
            'email' => 'Email atau password salah, atau akun Anda sedang tidak aktif.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}
