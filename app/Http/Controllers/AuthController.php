<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Procesa el inicio de sesión del personal.
     */
    public function loginWeb(Request $request)
    {
        // 1. Validar las credenciales
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Intentar autenticar contra MongoDB
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            // Accedemos al rol (Asegúrate de tener este campo en tu colección 'users')
            $role = $user->role; 

            // 3. Redirección basada en Roles para GestiónC
            return match ($role) {
                'Administrador' => redirect()->route('dashboard')
                                    ->with('success', 'Acceso total concedido.'),
                
                'Médico'        => redirect()->route('web.appointments.index')
                                    ->with('success', 'Agenda del día lista, Doctor.'),

                'Recepcionista' => redirect()->route('web.appointments.pending')
                                    ->with('success', 'Bandeja de solicitudes actualizada.'),

                default         => redirect()->route('home'),
            };
        }

        // Si las credenciales fallan
        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros del personal.',
        ])->onlyInput('email');
    }

    /**
     * Cierra la sesión y limpia la sesión flash.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Sesión terminada. Vuelve pronto.');
    }
}