<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ExploraGT | Iniciar Sesión</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: linear-gradient(135deg, #0A1E3F 0%, #1A355E 100%);
      background-attachment: fixed;
      font-family: 'Poppins', sans-serif;
      color: #E5E7EB;
    }

    .glass {
      background: rgba(17, 25, 40, 0.75);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .logo {
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen">

  <div class="glass rounded-3xl shadow-2xl p-10 w-full max-w-md text-center">

    <!-- LOGO -->
    <div class="flex justify-center mb-6">
      <img src="{{ asset('logo_agencia.png') }}"
     alt="Logo ExploraGT"
     class="logo w-24 h-24 rounded-full shadow-md border border-yellow-400/50">
    </div>

    <h2 class="text-3xl font-bold mb-6 text-white">Bienvenido a <span class="text-yellow-400">ExploraGT</span></h2>
    <p class="text-gray-300 mb-6 text-sm">Descubre lugares increíbles con nosotros</p>

    <!-- MENSAJE DE ERROR -->
    @if(session('error'))
      <div class="bg-red-600/70 text-white text-sm rounded-lg p-2 mb-4">
        {{ session('error') }}
      </div>
    @endif

    <!-- FORMULARIO -->
    <form action="{{ route('login.post') }}" method="POST" class="space-y-6 text-left">
      @csrf

      <div>
        <label for="email" class="block text-gray-200 font-semibold mb-1">Correo electrónico</label>
        <input type="email" id="email" name="email" required
               class="w-full p-3 rounded-lg bg-gray-800/50 border-none focus:ring-2 focus:ring-yellow-400 text-gray-100 placeholder-gray-400"
               placeholder="ejemplo@exploragt.com">
      </div>

      <div>
        <label for="password" class="block text-gray-200 font-semibold mb-1">Contraseña</label>
        <input type="password" id="password" name="password" required
               class="w-full p-3 rounded-lg bg-gray-800/50 border-none focus:ring-2 focus:ring-yellow-400 text-gray-100 placeholder-gray-400"
               placeholder="••••••••">
      </div>

      <button type="submit"
              class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-3 rounded-lg shadow-lg transition duration-300">
        Ingresar
      </button>
    </form>

    <!-- OPCIONES -->
    <p class="mt-6 text-sm text-gray-300">¿No tienes cuenta?
      <a href="#" class="text-yellow-400 hover:underline">Regístrate</a>
    </p>

    <div class="mt-8">
      <a href="#" class="inline-block bg-gray-700/50 hover:bg-gray-600/60 text-gray-100 font-semibold px-6 py-2 rounded-lg transition">
        Explorar como invitado
      </a>
    </div>

  </div>

</body>
</html>
