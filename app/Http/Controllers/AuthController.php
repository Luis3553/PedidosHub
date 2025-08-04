<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('carrito.index');
        }
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'contraseña' => 'required',
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->contraseña
        ];
        $remember = $request->has('recordarme');

        // Attempt to log in with the credentials
        if (Auth::attempt($credentials, $remember)) {
            return redirect()->route('carrito.index');
        } else {
            return back()->withErrors(['email' => 'Credenciales Inválidas']);
        }

        return back()->withErrors(['email' => 'Credenciales Inválidas']);
    }

    // Show registration form
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios',
            'contraseña' => 'required|min:6',
            'confirmar_contraseña' => 'required|same:contraseña',
            'accept_terms' => 'accepted'
        ], [
            'nombre.max' => 'El campo nombre no debe exceder los 255 caracteres.',
            'email.email' => 'El campo email debe ser una dirección válida.',
            'email.unique' => 'El email ya está registrado.',
            'contraseña.required' => 'El campo contraseña es obligatorio.',
            'contraseña.min' => 'El campo contraseña debe tener al menos 6 caracteres.',
            'confirmar_contraseña.required' => 'El campo confirmar contraseña es obligatorio.',
            'confirmar_contraseña.same' => 'El campo confirmar contraseña debe coincidir con la contraseña.',
            'accept_terms.accepted' => 'Debe aceptar los términos y condiciones.'
        ]);

        $user = Usuario::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'contraseña' => Hash::make($request->contraseña),
            'rol' => 'user'
        ]);

        $user->assignRole('user');

        return redirect()->route('auth.login')->with('success', 'Account created successfully. Please log in.');
    }

    // Handle logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('auth.login')->with('success', 'Logged out successfully.');
    }
}
