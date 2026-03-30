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
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))
                ->with('status', 'Has iniciado sesión correctamente. Bienvenido de nuevo.');
        }

        return back()
            ->withErrors(['email' => 'Credenciales inválidas'])
            ->onlyInput('email')
            ->with('error', 'No se pudo iniciar sesión. Verifica tu email y contraseña.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function registerDefaultAdmin()
    {
        $adminEmail = 'admin@bavaria.com';
        $admin = User::firstWhere('email', $adminEmail);

        if (!$admin) {
            User::create([
                'name' => 'Administrador Bavaria',
                'email' => $adminEmail,
                'password' => Hash::make('admin123'),
            ]);
        }

        return redirect()->route('login')->with('status', 'Administrador creado (si no existía).');
    }
}
