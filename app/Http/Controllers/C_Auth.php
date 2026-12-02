<?php

namespace App\Http\Controllers;

use App\Http\Requests\R_Login;
use App\Http\Requests\R_Register;
use App\Models\M_User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class C_Auth extends Controller
{
    public function showLanding()
    {
        return view('V_landing');
    }

    public function showLogin()
    {
        return view('auth.V_login');
    }

    public function login(R_Login $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectByRole();
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.V_register');
    }

    public function register(R_Register $request)
    {
        $user = M_User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    private function redirectByRole()
    {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'umkm' => redirect()->route('billboard.index'),
            'investor' => redirect()->route('billboard.index'),
            default => redirect()->route('landing'),
        };
    }
}
