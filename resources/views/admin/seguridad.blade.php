<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Seguridad y Accesos — Admin Rancho La Chula</title>
  <link rel="icon" type="image/png" href="/Imagenes/logoRC.png">
  <link rel="apple-touch-icon" href="/Imagenes/logoRC.png">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  theme: { extend: {
    colors: {
      'light-primary': '#882D15','light-on-primary': '#FFFFFF','light-primary-container': '#A8442A','light-on-primary-container': '#FFD9CF',
      'light-secondary': '#2D6953','light-on-secondary': '#FFFFFF','light-secondary-container': '#B1F0D4','light-on-secondary-container': '#336F59',
      'light-error': '#BA1A1A','light-on-error': '#FFFFFF','light-error-container': '#FFDAD6','light-on-error-container': '#93000A',
      'light-surface': '#FFF8F6','light-surface-container-lowest': '#FFFFFF','light-surface-container-low': '#FFF1ED','light-surface-container': '#FEE9E5','light-surface-container-high': '#F8E4DF','light-surface-container-highest': '#F2DED9',
      'light-on-surface': '#231917','light-on-surface-variant': '#56423D','light-outline': '#8A726C','light-outline-variant': '#DDC0B9','light-scrim':'#000000',
    },
    borderRadius: { 'sm': '6px','DEFAULT': '12px','md': '16px','lg': '20px','xl': '24px','full': '9999px' },
    fontFamily: { 'display': ['"Playfair Display"', 'sans-serif'],'headline': ['"Playfair Display"', 'sans-serif'],'title': ['"Poppins"', 'sans-serif'],'body': ['"Poppins"', 'sans-serif'],'label': ['"Poppins"', 'sans-serif'],'mono': ['"Spline Sans Mono"', 'monospace'] },
    fontSize: {
      'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '600' }],
      'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '600' }],
      'headline-md': ['26px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '600' }],
      'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
      'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.1px', fontWeight: '600' }],
      'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0.1px', fontWeight: '400' }],
      'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.25px', fontWeight: '600' }],
      'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '500' }],
    },
  } }
};
</script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&amp;family=Poppins:wght@400;500;600;700&amp;family=Spline+Sans+Mono:wght@500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined{display:inline-block;line-height:1!important;vertical-align:middle;}[hidden]{display:none!important;}</style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col">
    <header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-6 lg:px-12 py-4 flex items-center justify-between gap-6">
        <div class="flex items-center gap-3">
          <img src="/Imagenes/logoRC.png" alt="Rancho La Chula" class="h-12 w-auto">
          <div class="flex flex-col">
            <span class="font-headline text-title-lg text-light-on-surface">Rancho La Chula</span>
            <span class="font-label text-label-sm text-light-on-surface-variant">Panel de administración</span>
          </div>
        </div>
        <nav aria-label="Navegación administrativa" class="hidden md:flex items-center gap-6">
          <a href="/admin" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">Resumen y agenda</a>
          <a href="/admin/imagenes" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">Sitio web</a>
          <a href="/admin/seguridad" class="font-label text-label-lg text-light-primary border-b-2 border-light-primary pb-0.5">Seguridad</a>
        </nav>
        <div class="flex items-center gap-3">
          <button id="open-add-admin-btn" type="button" class="inline-flex items-center justify-center gap-2 rounded-full bg-light-primary text-light-on-primary px-5 py-2.5 font-label text-label-lg shadow-sm transition-colors duration-150 hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
            <span class="hidden sm:inline">Nuevo administrador</span>
          </button>
          <form method="POST" action="/admin/logout">
            @csrf
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-2.5 font-label text-label-lg hover:bg-light-surface-container-low transition-colors">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
              <span class="hidden sm:inline">Salir</span>
            </button>
          </form>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-6 lg:px-12 py-8 lg:py-10 flex flex-col gap-8">
      @if (session('status'))
        <div class="rounded-xl bg-light-secondary-container text-light-on-secondary-container px-4 py-3 text-sm font-label">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="rounded-xl bg-light-error-container text-light-on-error-container px-4 py-3 text-sm font-label">{{ $errors->first() }}</div>
      @endif

      <div class="flex flex-col gap-1">
        <h1 class="font-display text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Seguridad, accesos y administradores</h1>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Consulta la bitácora de inicios de sesión y administra cuentas, roles y contraseñas del equipo.</p>
      </div>

      <section aria-label="Resumen de seguridad" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-stretch">
        <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Administradores activos</span>
            <span class="font-headline text-headline-lg text-light-secondary tabular-nums">{{ $admins->where('active', true)->count() }}</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">verified_user</span></span>
        </div>
        <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Inicios de sesión exitosos</span>
            <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $logs->where('successful', true)->count() }}</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-surface-container-low text-light-on-surface-variant inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">login</span></span>
        </div>
        <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Intentos fallidos</span>
            <span class="font-headline text-headline-lg text-light-error tabular-nums">{{ $logs->where('successful', false)->count() }}</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-error-container text-light-on-error-container inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">gpp_maybe</span></span>
        </div>
      </section>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <article class="lg:col-span-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-md flex flex-col gap-5">
          <header class="flex items-start justify-between gap-4 border-b border-light-outline-variant pb-4">
            <div class="flex flex-col gap-1">
              <h2 class="font-headline text-headline-md text-light-on-surface">Administradores y contraseñas</h2>
              <p class="font-body text-body-md text-light-on-surface-variant">Gestiona quién tiene acceso al panel y actualiza contraseñas.</p>
            </div>
            <span class="material-symbols-outlined text-headline-md text-light-primary" aria-hidden="true">manage_accounts</span>
          </header>

          <div class="flex flex-col gap-4">
            @foreach ($admins as $admin)
              <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-low p-4 flex flex-col gap-3">
                <div class="flex flex-wrap items-start justify-between gap-2">
                  <div class="flex flex-col">
                    <div class="flex items-center gap-2 flex-wrap">
                      <span class="font-title text-title-md text-light-on-surface">{{ $admin->name }}</span>
                      <span class="rounded-full bg-light-surface-container text-light-primary px-2.5 py-0.5 font-label text-label-sm">{{ $admin->role }}</span>
                    </div>
                    <span class="font-mono text-label-sm text-light-on-surface-variant">{{ $admin->email }}</span>
                    <span class="font-label text-label-sm text-light-on-surface-variant">Usuario: {{ $admin->username }}</span>
                  </div>
                  @if ($admin->active)
                    <span class="rounded-full bg-light-secondary-container text-light-on-secondary-container px-3 py-0.5 font-label text-label-sm">Activo</span>
                  @else
                    <span class="rounded-full bg-light-error-container text-light-on-error-container px-3 py-0.5 font-label text-label-sm">Suspendido</span>
                  @endif
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2 text-label-sm font-body text-light-on-surface-variant">
                  <span>Último acceso: {{ $admin->last_login_at ? $admin->last_login_at->format('d/m/Y H:i') : 'Sin accesos aún' }}</span>
                  <span class="font-mono">{{ $admin->password_updated_at ? 'Actualizada ' . $admin->password_updated_at->diffForHumans() : 'Sin cambio' }}</span>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-light-outline-variant">
                  <button type="button" data-change-pass="{{ $admin->id }}" data-name="{{ e($admin->name) }}" data-email="{{ e($admin->email) }}" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3.5 py-1.5 font-label text-label-sm hover:border-light-primary hover:text-light-primary transition-colors">
                    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">key</span>
                    <span>Cambiar contraseña</span>
                  </button>
                  <div class="flex items-center gap-3">
                    <form method="POST" action="/admin/seguridad/usuarios/{{ $admin->id }}/toggle">
                      @csrf
                      <button type="submit" class="font-label text-label-sm text-light-primary hover:underline">{{ $admin->active ? 'Suspender' : 'Reactivar' }}</button>
                    </form>
                    @if ($admin->role !== 'Propietario')
                      <form method="POST" action="/admin/seguridad/usuarios/{{ $admin->id }}/eliminar" onsubmit="return confirm('¿Eliminar este administrador?');">
                        @csrf
                        <button type="submit" class="font-label text-label-sm text-light-error hover:underline">Eliminar</button>
                      </form>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </article>

        <article class="lg:col-span-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-md flex flex-col gap-5">
          <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-light-outline-variant pb-4">
            <div class="flex flex-col gap-1">
              <h2 class="font-headline text-headline-md text-light-on-surface">Bitácora de inicios de sesión</h2>
              <p class="font-body text-body-md text-light-on-surface-variant">Registro cronológico de accesos e intentos al panel.</p>
            </div>
            <div class="relative w-full sm:w-56">
              <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
              <input id="log-search" type="search" placeholder="Buscar usuario o IP..." class="w-full rounded-full border border-light-outline-variant bg-light-surface-container-low pl-10 pr-4 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:border-light-primary focus:ring-light-primary">
            </div>
          </header>

          <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filtrar bitácora">
            <button type="button" data-log-filter="all" aria-pressed="true" class="log-filter-tab rounded-full bg-light-primary text-light-on-primary px-4 py-1.5 font-label text-label-sm">Todos</button>
            <button type="button" data-log-filter="success" aria-pressed="false" class="log-filter-tab rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-primary">Exitosos</button>
            <button type="button" data-log-filter="failed" aria-pressed="false" class="log-filter-tab rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-primary">Fallidos</button>
          </div>

          <div id="login-logs-list" class="flex flex-col gap-3"></div>
        </article>
      </div>
    </main>

    <!-- Add Admin Modal -->
    <div id="add-admin-modal" hidden class="fixed inset-0 z-50 flex items-center justify-center bg-light-scrim/50 p-4">
      <div role="dialog" aria-modal="true" aria-labelledby="add-admin-title" class="w-full max-w-md rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-xl p-6 flex flex-col gap-5">
        <div class="flex items-start justify-between gap-4 border-b border-light-outline-variant pb-3">
          <div class="flex flex-col gap-0.5">
            <h2 id="add-admin-title" class="font-headline text-headline-md text-light-on-surface">Nuevo administrador</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Crea una cuenta con acceso al panel.</p>
          </div>
          <button id="close-add-admin-btn" type="button" aria-label="Cerrar ventana" class="w-9 h-9 rounded-full border border-light-outline-variant inline-flex items-center justify-center text-light-on-surface hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span></button>
        </div>
        <form method="POST" action="/admin/seguridad/usuarios" class="flex flex-col gap-4">
          @csrf
          <div class="flex flex-col gap-1">
            <label for="new-admin-name" class="font-label text-label-sm text-light-on-surface-variant">Nombre completo *</label>
            <input id="new-admin-name" name="name" type="text" required class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
          </div>
          <div class="flex flex-col gap-1">
            <label for="new-admin-email" class="font-label text-label-sm text-light-on-surface-variant">Correo *</label>
            <input id="new-admin-email" name="email" type="email" required autocomplete="email" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
          </div>
          <div class="flex flex-col gap-1">
            <label for="new-admin-username" class="font-label text-label-sm text-light-on-surface-variant">Usuario *</label>
            <input id="new-admin-username" name="username" type="text" required autocomplete="username" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
          </div>
          <div class="flex flex-col gap-1">
            <label for="new-admin-role" class="font-label text-label-sm text-light-on-surface-variant">Rol *</label>
            <select id="new-admin-role" name="role" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
              <option value="Coordinador">Coordinador de eventos</option>
              <option value="Editor">Editor de sitio web</option>
              <option value="Propietario">Propietario (acceso total)</option>
            </select>
          </div>
          <div class="flex flex-col gap-1">
            <label for="new-admin-pass" class="font-label text-label-sm text-light-on-surface-variant">Contraseña inicial *</label>
            <input id="new-admin-pass" name="password" type="password" required minlength="6" autocomplete="new-password" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-mono text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
          </div>
          <div class="flex items-center justify-end gap-3 pt-2">
            <button id="cancel-add-admin-btn" type="button" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-5 py-2.5 font-label text-label-lg hover:bg-light-surface-container-low">Cancelar</button>
            <button type="submit" class="rounded-full bg-light-primary text-light-on-primary px-6 py-2.5 font-label text-label-lg hover:bg-light-primary-container">Crear cuenta</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Change Password Modal -->
    <div id="password-modal" hidden class="fixed inset-0 z-50 flex items-center justify-center bg-light-scrim/50 p-4">
      <div role="dialog" aria-modal="true" aria-labelledby="password-modal-title" class="w-full max-w-md rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-xl p-6 flex flex-col gap-5">
        <div class="flex items-start justify-between gap-4 border-b border-light-outline-variant pb-3">
          <div class="flex flex-col gap-0.5">
            <h2 id="password-modal-title" class="font-headline text-headline-md text-light-on-surface">Cambiar contraseña</h2>
            <p id="password-modal-subtitle" class="font-body text-body-md text-light-on-surface-variant">Actualiza la clave de acceso.</p>
          </div>
          <button id="close-password-modal-btn" type="button" aria-label="Cerrar ventana" class="w-9 h-9 rounded-full border border-light-outline-variant inline-flex items-center justify-center text-light-on-surface hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span></button>
        </div>
        <form id="change-password-form" method="POST" action="#" class="flex flex-col gap-4">
          @csrf
          <div class="flex flex-col gap-1">
            <label for="update-pass-input" class="font-label text-label-sm text-light-on-surface-variant">Nueva contraseña *</label>
            <input id="update-pass-input" name="password" type="password" required minlength="6" autocomplete="new-password" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-mono text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
          </div>
          <div class="flex flex-col gap-1">
            <label for="update-pass-confirm" class="font-label text-label-sm text-light-on-surface-variant">Confirmar contraseña *</label>
            <input id="update-pass-confirm" name="password_confirmation" type="password" required minlength="6" autocomplete="new-password" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-mono text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
          </div>
          <div class="flex items-center justify-end gap-3 pt-2">
            <button id="cancel-password-modal-btn" type="button" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-5 py-2.5 font-label text-label-lg hover:bg-light-surface-container-low">Cancelar</button>
            <button type="submit" class="rounded-full bg-light-primary text-light-on-primary px-6 py-2.5 font-label text-label-lg hover:bg-light-primary-container">Actualizar contraseña</button>
          </div>
        </form>
      </div>
    </div>

    <footer class="bg-light-surface-container-low border-t border-light-outline-variant mt-auto">
      <div class="max-w-7xl mx-auto px-6 lg:px-12 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2.5">
          <img src="/Imagenes/logoRC.png" alt="Rancho La Chula" class="h-10 w-auto">
          <span class="font-headline text-title-md text-light-on-surface">Rancho La Chula</span>
          <span class="font-body text-body-md text-light-on-surface-variant">· Seguridad y accesos</span>
        </div>
        <div class="flex items-center gap-6">
          <a href="/admin" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Resumen y agenda</a>
          <a href="/admin/imagenes" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Sitio web</a>
        </div>
      </div>
    </footer>
  </div>

  @php
    $logsJson = $logs->map(function($l){
      return [
        'id' => $l->id,
        'user' => $l->name ?: ($l->username ?: 'Desconocido'),
        'email' => $l->username ?: '',
        'status' => $l->successful ? 'success' : 'failed',
        'date' => $l->created_at ? $l->created_at->format('d/m/Y H:i') : '',
        'device' => $l->user_agent ? IlluminateSupportStr::limit($l->user_agent, 40) : 'N/D',
        'ip' => $l->ip ?: 'N/D',
      ];
    })->values();
  @endphp

  <script>
    (function () {
      var loginLogs = @json($logsJson);
      var activeLogFilter = "all";
      var logSearchQuery = "";
      var logsListEl = document.getElementById("login-logs-list");
      var logSearchEl = document.getElementById("log-search");

      function escapeHtml(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }

      function renderLogs() {
        var q = logSearchQuery.trim().toLowerCase();
        var filtered = loginLogs.filter(function (log) {
          var matchesFilter = activeLogFilter === "all" || log.status === activeLogFilter;
          var hay = (log.user + ' ' + log.email + ' ' + log.ip + ' ' + log.device).toLowerCase();
          var matchesQuery = !q || hay.indexOf(q) !== -1;
          return matchesFilter && matchesQuery;
        });
        logsListEl.innerHTML = "";
        if (filtered.length === 0) {
          var empty = document.createElement("div");
          empty.className = "rounded-xl border border-light-outline-variant bg-light-surface-container-low p-6 text-center font-body text-body-md text-light-on-surface-variant";
          empty.textContent = "No hay registros de acceso con ese filtro.";
          logsListEl.appendChild(empty);
          return;
        }
        filtered.forEach(function (log) {
          var row = document.createElement("div");
          row.className = "rounded-xl border border-light-outline-variant bg-light-surface-container-low p-4 flex flex-col gap-2";
          var badge = log.status === "success"
            ? '<span class="rounded-full bg-light-secondary-container text-light-on-secondary-container px-2.5 py-0.5 font-label text-label-sm">Exitoso</span>'
            : '<span class="rounded-full bg-light-error-container text-light-on-error-container px-2.5 py-0.5 font-label text-label-sm">Fallido</span>';
          row.innerHTML =
            '<div class="flex items-center justify-between gap-2">' +
              '<div class="flex flex-col">' +
                '<span class="font-title text-title-md text-light-on-surface">' + escapeHtml(log.user) + "</span>" +
                '<span class="font-mono text-label-sm text-light-on-surface-variant">' + escapeHtml(log.email) + "</span>" +
              "</div>" + badge +
            "</div>" +
            '<div class="flex flex-wrap items-center justify-between gap-2 text-label-sm font-mono text-light-on-surface-variant tabular-nums pt-1 border-t border-light-outline-variant">' +
              "<span>" + escapeHtml(log.date) + "</span>" +
              "<span>" + escapeHtml(log.device) + " · IP " + escapeHtml(log.ip) + "</span>" +
            "</div>";
          logsListEl.appendChild(row);
        });
      }

      document.querySelectorAll(".log-filter-tab").forEach(function (tab) {
        tab.addEventListener("click", function () {
          activeLogFilter = tab.getAttribute("data-log-filter");
          document.querySelectorAll(".log-filter-tab").forEach(function (t) {
            var active = t === tab;
            t.setAttribute("aria-pressed", active ? "true" : "false");
            t.className = active
              ? "log-filter-tab rounded-full bg-light-primary text-light-on-primary px-4 py-1.5 font-label text-label-sm"
              : "log-filter-tab rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-primary";
          });
          renderLogs();
        });
      });
      logSearchEl.addEventListener("input", function () { logSearchQuery = logSearchEl.value; renderLogs(); });

      var addModal = document.getElementById("add-admin-modal");
      document.getElementById("open-add-admin-btn").addEventListener("click", function () { addModal.hidden = false; });
      document.getElementById("close-add-admin-btn").addEventListener("click", function () { addModal.hidden = true; });
      document.getElementById("cancel-add-admin-btn").addEventListener("click", function () { addModal.hidden = true; });
      addModal.addEventListener('click', function(e){ if(e.target === addModal) addModal.hidden = true; });

      var passModal = document.getElementById("password-modal");
      var passForm = document.getElementById("change-password-form");
      document.getElementById("close-password-modal-btn").addEventListener("click", function () { passModal.hidden = true; });
      document.getElementById("cancel-password-modal-btn").addEventListener("click", function () { passModal.hidden = true; });
      passModal.addEventListener('click', function(e){ if(e.target === passModal) passModal.hidden = true; });

      document.querySelectorAll("[data-change-pass]").forEach(function(btn){
        btn.addEventListener("click", function(){
          var id = btn.getAttribute("data-change-pass");
          var name = btn.getAttribute("data-name") || '';
          var email = btn.getAttribute("data-email") || '';
          document.getElementById("password-modal-subtitle").textContent = "Cuenta: " + name + " (" + email + ")";
          passForm.action = "/admin/seguridad/usuarios/" + id + "/password";
          passForm.reset();
          passModal.hidden = false;
        });
      });

      renderLogs();
    })();
  </script>
</body>
</html>