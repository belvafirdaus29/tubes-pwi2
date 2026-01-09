<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        // Try to find employee by email or NIP
        $employee = Employee::where('email', $credentials['login'])
            ->orWhere('nip', $credentials['login'])
            ->first();

        if ($employee && Hash::check($credentials['password'], $employee->password)) {
            if (!$employee->isActive()) {
                return back()->withErrors([
                    'login' => 'Akun Anda tidak aktif. Silakan hubungi administrator.',
                ]);
            }

            Auth::guard('web')->login($employee, $request->filled('remember'));

            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'login' => 'Email/NIP atau password salah.',
        ])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}