<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-primary rounded-full mb-4">
                <i class="fas fa-lock text-2xl text-white"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Recuperar Contraseña</h2>
            <p class="text-gray-600 mt-2">Ingresa tu correo para recibir un enlace de recuperación</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-8">
            @if(session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('status') }}
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
            @endif

            @if(session('warning'))
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded mb-4">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                {{ session('warning') }}
            </div>
            @endif

            {{-- SOLO MOSTRAR EN DESARROLLO --}}
            @if(session('debug_link') && app()->environment('local', 'development'))
            <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4 mb-4">
                <p class="font-bold text-yellow-800 mb-2">🔧 Modo Desarrollo</p>
                <p class="text-sm text-yellow-700 mb-2">El email no se envió porque el servidor de correo no está configurado.</p>
                <p class="text-sm text-yellow-700 mb-2">Usa este enlace para restablecer la contraseña:</p>
                <a href="{{ session('debug_link') }}" 
                   class="block w-full text-center bg-primary text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-key mr-2"></i> Restablecer Contraseña
                </a>
                <p class="text-xs text-yellow-600 mt-2 break-all">{{ session('debug_link') }}</p>
            </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Correo Electrónico
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               value="{{ old('email') }}"
                               class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary @error('email') border-red-500 @enderror"
                               placeholder="admin@sistema.com"
                               required
                               autofocus>
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" 
                        class="w-full py-3 px-4 bg-primary text-white rounded-lg hover:bg-blue-700 transition font-medium">
                    <i class="fas fa-paper-plane mr-2"></i> Enviar Enlace de Recuperación
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-primary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver al inicio de sesión
                </a>
            </div>
        </div>

        {{-- SOLO EN PRODUCCIÓN, NO MOSTRAR AYUDA TÉCNICA --}}
        @if(app()->environment('local', 'development'))
        <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <h3 class="text-sm font-bold text-yellow-800 mb-2">
                <i class="fas fa-info-circle mr-1"></i> Información para Usted
            </h3>
            <p class="text-xs text-yellow-700">
                Revise su carpeta de span en su correo .
            </p>
        </div>
        @endif
    </div>
</body>
</html>