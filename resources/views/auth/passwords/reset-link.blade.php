<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Recuperación de Contraseña</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f3f4f6; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: #3B82F6; margin-bottom: 5px;">Sistema de Inventario</h1>
            <p style="color: #6B7280;">Recuperación de Contraseña</p>
        </div>
        
        <p style="color: #374151; font-size: 16px;">Hola <strong>{{ $user->name }}</strong>,</p>
        
        <p style="color: #374151;">Hemos recibido una solicitud para restablecer la contraseña de tu cuenta.</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('password.reset', ['token' => $token, 'email' => $email]) }}" 
               style="background-color: #3B82F6; color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;">
                Restablecer Contraseña
            </a>
        </div>
        
        <p style="color: #6B7280; font-size: 14px;">
            O copia y pega el siguiente enlace en tu navegador:
        </p>
        <p style="background-color: #F3F4F6; padding: 10px; border-radius: 5px; word-break: break-all; font-size: 12px; color: #3B82F6;">
            {{ route('password.reset', ['token' => $token, 'email' => $email]) }}
        </p>
        
        <div style="border-top: 1px solid #E5E7EB; margin-top: 30px; padding-top: 20px;">
            <p style="color: #9CA3AF; font-size: 12px;">
                Este enlace expirará en 60 minutos por seguridad.<br>
                Si no solicitaste este cambio, ignora este mensaje.
            </p>
        </div>
    </div>
</body>
</html>