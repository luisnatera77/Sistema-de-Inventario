<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmergencyRecoveryController extends Controller
{
    /**
     * Mostrar formulario de recuperación de emergencia
     */
    public function showEmergencyForm()
    {
        return view('auth.passwords.emergency');
    }

    /**
     * Procesar recuperación de emergencia con preguntas de seguridad
     */
    public function emergencyRecovery(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'security_answer' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // Verificar respuesta de seguridad (si implementaste ese campo)
        if ($user->security_answer && Hash::check($request->security_answer, $user->security_answer)) {
            // Resetear contraseña a una temporal
            $tempPassword = 'Temp' . rand(100000, 999999) . '!';
            $user->update([
                'password' => Hash::make($tempPassword),
            ]);

            return view('auth.passwords.temp-password', [
                'tempPassword' => $tempPassword,
                'user' => $user,
            ]);
        }

        return back()->withErrors([
            'security_answer' => 'La respuesta de seguridad no es correcta.',
        ]);
    }
}