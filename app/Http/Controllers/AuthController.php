<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pemilik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    // Menampilkan halaman login admin
    public function showAdminLogin()
    {
        return view('auth.login-admin');
    }

    // Proses login pengguna
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('web')->attempt($credentials)) {

            $user = Auth::guard('web')->user();
            $role = strtolower(trim($user->ROLE));

            if ($role === 'pengguna') {
                $request->session()->regenerate();

                return redirect()->route('dashboard');
            }

            Auth::guard('web')->logout();

            return back()
                ->withErrors([
                    'email' => 'Akun admin harus masuk melalui halaman login admin.',
                ])
                ->onlyInput('email');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }

    // Proses login admin
    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('web')->attempt($credentials)) {

            $user = Auth::guard('web')->user();
            $role = strtolower(trim($user->ROLE));

            if ($role === 'admin') {
                $request->session()->regenerate();

                return redirect()->route('admin.dashboard');
            }

            Auth::guard('web')->logout();

            return back()
                ->withErrors([
                    'email' => 'Akun ini bukan akun admin.',
                ])
                ->onlyInput('email');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }

    // Logout admin
    public function logoutAdmin(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }


    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }


}
