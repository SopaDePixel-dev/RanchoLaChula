<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Rancho La Chula</title>
  <link rel="icon" type="image/png" href="/Imagenes/logoRC.png">
  <link rel="apple-touch-icon" href="/Imagenes/logoRC.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; background: #FFF8F6; color: #231917; }
    .font-display { font-family: 'Playfair Display', serif; }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4">
  <div class="w-full max-w-md">
    <div class="text-center mb-8">
      <img src="/Imagenes/logoRC.png" alt="Rancho La Chula" class="h-20 w-auto mx-auto mb-4">
      <p class="text-sm tracking-wide uppercase text-[#8A726C]">Panel de administración</p>
      <h1 class="font-display text-3xl font-semibold text-[#231917] mt-2">Iniciar sesión</h1>
    </div>

    <div class="bg-white border border-[#DDC0B9] rounded-2xl shadow-sm p-6">
      @if ($errors->any())
        <div class="mb-4 rounded-xl bg-[#FFDAD6] text-[#93000A] px-4 py-3 text-sm">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="/admin/login" class="space-y-4">
        @csrf
        <div>
          <label for="usuario" class="block text-sm font-medium text-[#56423D] mb-1">Usuario</label>
          <input id="usuario" name="usuario" type="text" value="{{ old('usuario') }}" required autofocus
            class="w-full rounded-xl border border-[#DDC0B9] bg-[#FFF8F6] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#882D15]/30 focus:border-[#882D15]">
        </div>
        <div>
          <label for="password" class="block text-sm font-medium text-[#56423D] mb-1">Contraseña</label>
          <div class="relative">
            <input id="password" name="password" type="password" required
              class="w-full rounded-xl border border-[#DDC0B9] bg-[#FFF8F6] px-4 py-3 pr-12 text-sm focus:outline-none focus:ring-2 focus:ring-[#882D15]/30 focus:border-[#882D15]">
            <button type="button" id="togglePassword" aria-label="Mostrar contraseña" class="absolute inset-y-0 right-0 px-3 flex items-center text-[#8A726C] hover:text-[#882D15]">
              <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              </svg>
              <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.477 10.49a3 3 0 0 0 4.243 4.243M9.88 5.09A9.953 9.953 0 0 1 12 5c4.477 0 8.268 2.943 9.542 7a9.978 9.978 0 0 1-4.132 5.411M6.228 6.228A9.978 9.978 0 0 0 2.458 12c1.274 4.057 5.065 7 9.542 7a9.953 9.953 0 0 0 4.07-.855" />
              </svg>
            </button>
          </div>
        </div>
        <button type="submit" class="w-full rounded-full bg-[#882D15] text-white px-6 py-3 font-semibold hover:bg-[#A8442A] transition-colors">
          Entrar
        </button>
      </form>
    </div>

    <p class="text-center text-xs text-[#8A726C] mt-6">Acceso privado · Rancho La Chula</p>
  </div>

  <script>
    (function () {
      var btn = document.getElementById('togglePassword');
      var input = document.getElementById('password');
      var eyeOpen = document.getElementById('eyeOpen');
      var eyeClosed = document.getElementById('eyeClosed');
      if (!btn || !input) return;
      btn.addEventListener('click', function () {
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
        eyeOpen.classList.toggle('hidden', show);
        eyeClosed.classList.toggle('hidden', !show);
      });
    })();
  </script>
</body>
</html>