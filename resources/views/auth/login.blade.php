<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SecureApp - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen flex items-center justify-center">

<div id="authCard" class="w-full max-w-md bg-gray-900/70 backdrop-blur-xl border border-gray-800 shadow-2xl rounded-2xl p-10 opacity-0 translate-y-6 transition-all duration-700 ease-out">

    <h1 class="text-3xl font-semibold text-white text-center mb-2">
        SecureApp
    </h1>

    <p class="text-gray-400 text-center mb-8">
        Acceso seguro al sistema
    </p>

    <form method="POST" action="/login">
        @csrf

      
        <div class="mb-5">
            <label class="block text-sm text-gray-400 mb-2">
                Usuario
            </label>
            <input 
                type="text"
                name="name"
                required
                class="w-full bg-gray-800 border border-gray-700 text-white p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition"
                placeholder="Ingresa tu usuario"
            >
        </div>

       
        <div class="mb-6">
            <label class="block text-sm text-gray-400 mb-2">
                Contraseña
            </label>
            <input 
                type="password"
                name="password"
                required
                class="w-full bg-gray-800 border border-gray-700 text-white p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition"
                placeholder="••••••••"
            >
        </div>

        <!-- Botón -->
        <button 
            type="submit"
            class="w-full bg-white text-black py-3 rounded-lg font-medium hover:bg-gray-200 transition duration-300"
        >
            Iniciar sesión
        </button>

    </form>

    <p class="text-center text-gray-500 text-sm mt-6">
        ¿No tienes cuenta?
        <a href="/register" class="text-white font-semibold hover:underline">
            Regístrate
        </a>
    </p>

</div>

</body>
</html>