<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    /**
     * Mostrar formulario de solicitud de reseteo
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Enviar enlace de reseteo por email
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'No encontramos un usuario con ese correo electrónico.',
        ]);

        try {
            // Usar el sistema de Password de Laravel
            $status = Password::sendResetLink(
                $request->only('email')
            );

            if ($status === Password::RESET_LINK_SENT) {
                return back()->with('status', __($status));
            }

            return back()->withErrors(['email' => __($status)]);

        } catch (\Exception $e) {
            \Log::error('Error enviando email de recuperación: ' . $e->getMessage());
            
            // SOLO en desarrollo mostrar el link
            if (app()->environment('local', 'development')) {
                // Generar token manual para desarrollo
                $token = Str::random(64);
                $user = User::where('email', $request->email)->first();
                
                \DB::table('password_reset_tokens')->updateOrInsert(
                    ['email' => $request->email],
                    [
                        'token' => Hash::make($token),
                        'created_at' => now(),
                    ]
                );
                
                $resetUrl = route('password.reset', ['token' => $token, 'email' => $request->email]);
                
                return back()->with('debug_link', $resetUrl)
                           ->with('warning', 'Modo desarrollo: El email no se envió, pero aquí está el enlace.');
            }
            
            // En producción, mostrar error genérico
            return back()->with('error', 'Error al enviar el correo. Por favor, intente nuevamente más tarde.');
        }
    }

    /**
     * Mostrar formulario de reseteo de contraseña
     */
    public function showResetForm(Request $request, $token)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /**
     * Resetear la contraseña
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('status', __($status));
        }

        return back()->withErrors(['email' => [__($status)]]);
    }
}