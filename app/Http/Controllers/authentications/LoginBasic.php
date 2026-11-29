<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginBasic extends Controller
{
    // Halaman Login Admin
    public function index()
    {
        return view('content.authentications.auth-login-basic');
    }

    // Halaman Login Karyawan
    public function employeeIndex()
    {
        return view('content.authentications.auth-login-karyawan');
    }

    // Proses Login Admin
    public function login(Request $request): RedirectResponse
    {
        return $this->authenticateByRole($request, 'admin');
    }

    // Proses Login Karyawan
    public function employeeLogin(Request $request): RedirectResponse
    {
        return $this->authenticateByRole($request, 'user');
    }

    // Proses autentikasi berdasarkan role dan status akun
    private function authenticateByRole(Request $request, string $role): RedirectResponse
    {
        $request->validate([
            'email-username' => ['required'],
            'password' => ['required', 'string'],
        ]);

        $login = $request->input('email-username');

        $column = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'name';

        $user = User::where($column, $login)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors([
                    'email-username' => 'Email/username atau password salah.',
                ])
                ->onlyInput('email-username');
        }

        if ($user->role !== $role) {
            return back()
                ->withErrors([
                    'email-username' => $role === 'admin'
                        ? 'Akun ini bukan akun Admin. Silakan gunakan Login Karyawan.'
                        : 'Akun ini bukan akun Karyawan. Silakan gunakan Login Admin.',
                ])
                ->onlyInput('email-username');
        }

        if ($user->account_status === 'pending') {
            return back()
                ->withErrors([
                    'email-username' => 'Akun kamu masih menunggu persetujuan Admin.',
                ])
                ->onlyInput('email-username');
        }

        if ($user->account_status === 'rejected') {
            return back()
                ->withErrors([
                    'email-username' => 'Pendaftaran akun kamu ditolak oleh Admin.',
                ])
                ->onlyInput('email-username');
        }

        if ($user->account_status !== 'approved') {
            return back()
                ->withErrors([
                    'email-username' => 'Status akun tidak valid. Silakan hubungi Admin.',
                ])
                ->onlyInput('email-username');
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->route('dashboard-analytics');
    }

    // Logout
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth-login-basic');
    }
}
