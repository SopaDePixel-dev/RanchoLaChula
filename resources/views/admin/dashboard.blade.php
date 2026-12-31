<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Panel de Administrador — Rancho La Chula</title>
  <link rel="icon" type="image/png" href="/Imagenes/logoRC.png">
  <link rel="apple-touch-icon" href="/Imagenes/logoRC.png">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  theme: {
    extend: {
      colors: {
        'light-primary': '#882D15','light-on-primary': '#FFFFFF','light-primary-container': '#A8442A','light-on-primary-container': '#FFD9CF',
        'light-secondary': '#2D6953','light-on-secondary': '#FFFFFF','light-secondary-container': '#B1F0D4','light-on-secondary-container': '#336F59',
        'light-tertiary': '#005461','light-on-tertiary': '#FFFFFF','light-tertiary-container': '#006E7F','light-on-tertiary-container': '#A3EDFF',
        'light-error': '#BA1A1A','light-on-error': '#FFFFFF','light-error-container': '#FFDAD6','light-on-error-container': '#93000A',
        'light-background': '#FFF8F6','light-on-background': '#231917','light-surface': '#FFF8F6','light-surface-dim': '#EAD6D1','light-surface-bright': '#FFF8F6',
        'light-surface-container-lowest': '#FFFFFF','light-surface-container-low': '#FFF1ED','light-surface-container': '#FEE9E5','light-surface-container-high': '#F8E4DF','light-surface-container-highest': '#F2DED9',
        'light-on-surface': '#231917','light-surface-variant': '#FADCD5','light-on-surface-variant': '#56423D','light-outline': '#8A726C','light-outline-variant': '#DDC0B9',
        'light-inverse-surface': '#3A2E2B','light-inverse-on-surface': '#FFEDE9','light-inverse-primary': '#FFB4A2','light-shadow': '#000000','light-scrim': '#000000',
      },
      borderRadius: { 'sm': '6px','DEFAULT': '12px','md': '16px','lg': '20px','xl': '24px','full': '9999px' },
      fontFamily: { 'display': ['"Playfair Display"', 'sans-serif'],'headline': ['"Playfair Display"', 'sans-serif'],'title': ['"Poppins"', 'sans-serif'],'body': ['"Poppins"', 'sans-serif'],'label': ['"Poppins"', 'sans-serif'],'mono': ['"Spline Sans Mono"', 'monospace'] },
      fontSize: {
        'display-lg': ['52px', { lineHeight: '60px', letterSpacing: '-0.75px', fontWeight: '700' }],
        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '600' }],
        'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-md': ['26px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.1px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.25px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '500' }],
        'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
      },
    },
  },
};
</script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&amp;family=Poppins:wght@400;500;600;700&amp;family=Spline+Sans+Mono:wght@500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display:inline-block;line-height:1!important;vertical-align:middle; }
    [hidden] { display: none !important; }
  </style>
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
          <button type="button" data-admin-tab="resumen" class="admin-tab font-label text-label-lg text-light-primary border-b-2 border-light-primary pb-0.5">Resumen y agenda</button>
          <a href="/admin/imagenes" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">Sitio web</a>
          <button type="button" data-admin-tab="seguridad" class="admin-tab font-label text-label-lg text-light-on-surface-variant border-b-2 border-transparent pb-0.5 hover:text-light-primary transition-colors duration-150">Seguridad</button>
        </nav>

        <div class="flex items-center gap-3">
          <button id="open-manual-modal-btn" type="button" class="inline-flex items-center justify-center gap-2 rounded-full bg-light-primary text-light-on-primary px-5 py-2.5 font-label text-label-lg shadow-sm transition-colors duration-150 hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_circle</span>
            <span class="hidden sm:inline">Nueva reserva</span>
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

    <main id="resumen" data-admin-panel="resumen" class="flex-1 max-w-7xl w-full mx-auto px-6 lg:px-12 py-8 lg:py-10 flex flex-col gap-8">
      @if (session('status'))
        <div class="rounded-xl bg-light-secondary-container text-light-on-secondary-container px-4 py-3 text-sm font-label">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="rounded-xl bg-light-error-container text-light-on-error-container px-4 py-3 text-sm font-label">{{ $errors->first() }}</div>
      @endif

      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="flex flex-col gap-1">
          <h1 class="font-display text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Control de fechas y cotizaciones</h1>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Bloquea o libera días en el calendario, revisa solicitudes recibidas y confirma eventos.</p>
        </div>
      </div>

      <section aria-label="Métricas" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
        <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Solicitudes pendientes</span>
            <span id="kpi-pending" class="font-headline text-headline-lg text-light-primary tabular-nums">0</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-surface-container text-light-primary inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">mark_email_unread</span></span>
        </div>
        <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Fechas bloqueadas</span>
            <span id="kpi-confirmed" class="font-headline text-headline-lg text-light-secondary tabular-nums">0</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">event_available</span></span>
        </div>
        <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Fechas libres (mes)</span>
            <span id="kpi-free-days" class="font-headline text-headline-lg text-light-on-surface tabular-nums">0</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-surface-container-low text-light-on-surface-variant inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">calendar_today</span></span>
        </div>
        <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Invitados promedio</span>
            <span id="kpi-avg-guests" class="font-headline text-headline-lg text-light-on-surface tabular-nums">0</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-surface-container-low text-light-on-surface-variant inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">groups</span></span>
        </div>
      </section>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <article class="lg:col-span-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-md flex flex-col gap-5">
          <div class="inline-flex items-center gap-2 self-start rounded-full bg-light-surface-container-low border border-light-outline-variant/70 px-3 py-1">
            <span class="material-symbols-outlined text-[14px] text-light-on-surface-variant" aria-hidden="true">info</span>
            <span class="font-label text-label-sm text-light-on-surface-variant">Referencia visual · Ejemplo tomado de otro panel (agenda de administración)</span>
          </div>
          <header class="flex items-start justify-between gap-4">
            <div class="flex flex-col gap-1">
              <h2 class="font-headline text-headline-md text-light-on-surface">Agenda del rancho</h2>
              <p class="font-body text-body-md text-light-on-surface-variant">Toca un día para seleccionarlo y bloquear o liberar su disponibilidad.</p>
            </div>
            <span class="material-symbols-outlined text-headline-md text-light-primary" aria-hidden="true">edit_calendar</span>
          </header>

          <div class="flex items-center justify-between gap-2">
            <span id="admin-month-label" class="font-title text-title-lg text-light-on-surface">Diciembre 2026</span>
            <div class="flex items-center gap-2">
              <button id="admin-prev-month" type="button" aria-label="Mes anterior" class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
              </button>
              <button id="admin-next-month" type="button" aria-label="Mes siguiente" class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
              </button>
            </div>
          </div>

          <div class="grid grid-cols-7 gap-2 text-center">
            <span class="font-label text-label-sm text-light-on-surface-variant py-1">Lun</span>
            <span class="font-label text-label-sm text-light-on-surface-variant py-1">Mar</span>
            <span class="font-label text-label-sm text-light-on-surface-variant py-1">Mié</span>
            <span class="font-label text-label-sm text-light-on-surface-variant py-1">Jue</span>
            <span class="font-label text-label-sm text-light-on-surface-variant py-1">Vie</span>
            <span class="font-label text-label-sm text-light-on-surface-variant py-1">Sáb</span>
            <span class="font-label text-label-sm text-light-on-surface-variant py-1">Dom</span>
          </div>

          <div id="admin-calendar-grid" class="grid grid-cols-7 gap-2"></div>

          <div class="flex flex-wrap items-center gap-4 text-label-sm font-label text-light-on-surface-variant pt-2 border-t border-light-outline-variant">
            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-light-secondary inline-block"></span> Libre</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-light-error inline-block"></span> Ocupado / Bloqueado</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-light-primary inline-block"></span> Seleccionado</span>
          </div>

          <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant p-4 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2">
              <span id="selected-day-title" class="font-title text-title-md text-light-on-surface"></span>
              <span id="selected-day-status" class="rounded-full bg-light-secondary-container text-light-on-secondary-container px-3 py-1 font-label text-label-sm">Disponible</span>
            </div>
            <p id="selected-day-note" class="font-body text-body-md text-light-on-surface-variant">Sin evento asignado.</p>
            <form method="POST" action="/admin/fechas/toggle" id="toggle-day-form">
              @csrf
              <input type="hidden" name="fecha" id="toggle-day-date">
              <input type="hidden" name="motivo" id="toggle-day-motivo" value="Bloqueo manual del administrador">
              <button id="toggle-day-lock-btn" type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-2.5 font-label text-label-lg hover:border-light-primary hover:text-light-primary">
                <span id="toggle-day-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>
                <span id="toggle-day-label">Bloquear fecha</span>
              </button>
            </form>
          </div>
        </article>

        <article class="lg:col-span-7 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-md flex flex-col gap-5">
          <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-light-outline-variant pb-4">
            <div class="flex flex-col gap-1">
              <h2 class="font-headline text-headline-md text-light-on-surface">Solicitudes de cotización</h2>
              <p class="font-body text-body-md text-light-on-surface-variant">Mensajes y configuraciones enviadas desde el calendario.</p>
            </div>
            <div class="relative w-full sm:w-64">
              <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
              <input id="requests-search" type="search" placeholder="Buscar cliente o fecha..." class="w-full rounded-full border border-light-outline-variant bg-light-surface-container-low pl-10 pr-4 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:border-light-primary focus:ring-light-primary">
            </div>
          </header>

          <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filtrar solicitudes">
            <button type="button" data-filter="all" aria-pressed="true" class="filter-tab rounded-full bg-light-primary text-light-on-primary px-4 py-1.5 font-label text-label-sm">Todas</button>
            <button type="button" data-filter="pending" aria-pressed="false" class="filter-tab rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-primary">Pendientes</button>
            <button type="button" data-filter="confirmed" aria-pressed="false" class="filter-tab rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-primary">Confirmadas</button>
            <button type="button" data-filter="cancelled" aria-pressed="false" class="filter-tab rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-primary">Canceladas</button>
            <button type="button" data-filter="archived" aria-pressed="false" class="filter-tab rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-primary">Archivadas</button>
          </div>

          <div id="requests-list" class="flex flex-col gap-4"></div>
        </article>
      </div>
    </main>

    <section id="seguridad" data-admin-panel="seguridad" class="hidden flex-1 max-w-7xl w-full mx-auto px-6 lg:px-12 py-8 lg:py-10 flex-col gap-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="flex flex-col gap-1">
          <h1 class="font-display text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Seguridad, accesos y administradores</h1>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Consulta la bitácora de inicios de sesión y administra cuentas, roles y contraseñas del equipo.</p>
        </div>
        <button id="open-add-admin-btn" type="button" class="self-start md:self-auto inline-flex items-center justify-center gap-2 rounded-full bg-light-primary text-light-on-primary px-5 py-2.5 font-label text-label-lg shadow-sm transition-colors duration-150 hover:bg-light-primary-container">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
          <span>Nuevo administrador</span>
        </button>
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
    </section>

    <div id="manual-modal" hidden class="fixed inset-0 z-50 flex items-center justify-center bg-light-scrim/50 p-4">
      <div role="dialog" aria-modal="true" aria-labelledby="manual-modal-title" class="w-full max-w-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-xl p-6 lg:p-7 flex flex-col gap-5">
        <div class="flex items-start justify-between gap-4 border-b border-light-outline-variant pb-3">
          <div class="flex flex-col gap-0.5">
            <h2 id="manual-modal-title" class="font-headline text-headline-md text-light-on-surface">Registrar reserva manual</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Aparta una fecha directamente en la agenda del rancho.</p>
          </div>
          <button id="close-manual-modal-btn" type="button" aria-label="Cerrar ventana" class="w-9 h-9 rounded-full border border-light-outline-variant inline-flex items-center justify-center text-light-on-surface hover:bg-light-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
          </button>
        </div>

        <form id="manual-booking-form" method="POST" action="/admin/reservas/manual" class="flex flex-col gap-4">
          @csrf
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="sm:col-span-2 flex flex-col gap-1">
              <label for="manual-name" class="font-label text-label-sm text-light-on-surface-variant">Nombre del cliente *</label>
              <input id="manual-name" name="nombre" type="text" required autocomplete="name" placeholder="Ej. Familia Hernández" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
            </div>
            <div class="sm:col-span-2 flex flex-col gap-1">
              <label for="manual-email" class="font-label text-label-sm text-light-on-surface-variant">Correo del cliente *</label>
              <input id="manual-email" name="correo" type="email" required autocomplete="email" placeholder="cliente@correo.com" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
            </div>
            <div class="flex flex-col gap-1">
              <label for="manual-date" class="font-label text-label-sm text-light-on-surface-variant">Fecha *</label>
              <input id="manual-date" name="fecha" type="date" required min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-mono text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
            </div>
            <div class="flex flex-col gap-1">
              <label for="manual-guests" class="font-label text-label-sm text-light-on-surface-variant">Invitados *</label>
              <select id="manual-guests" name="invitados" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                <option value="100">100 invitados</option>
                <option value="150" selected>150 invitados</option>
                <option value="250">250 invitados</option>
                <option value="350">350 invitados</option>
                <option value="400">400 invitados</option>
                <option value="+500">+500 invitados</option>
              </select>
            </div>
            <div class="sm:col-span-2 flex flex-col gap-1">
              <label for="manual-phone" class="font-label text-label-sm text-light-on-surface-variant">Teléfono</label>
              <input id="manual-phone" name="telefono" type="tel" inputmode="tel" autocomplete="tel" placeholder="Ej. 228 190 4422" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-mono text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
            </div>
            <div class="sm:col-span-2 flex flex-col gap-1">
              <label for="manual-extra-time" class="font-label text-label-sm text-light-on-surface-variant">Tiempo extra</label>
              <select id="manual-extra-time" name="tiempo_extra" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                <option value="Sin tiempo extra">Sin tiempo extra</option>
                <option value="1 hora extra">1 hora extra</option>
                <option value="2 horas extra">2 horas extra</option>
                <option value="3 horas extra">3 horas extra</option>
                <option value="4 horas extra">4 horas extra</option>
                <option value="5+ horas extra">5+ horas extra</option>
              </select>
            </div>
            <div class="sm:col-span-2 flex flex-col gap-2">
              <span class="font-label text-label-sm text-light-on-surface-variant">Extras</span>
              <div class="grid grid-cols-2 gap-2">
                <label class="flex items-center gap-2 rounded-xl border border-light-outline-variant bg-light-surface-container-low px-3 py-2 text-sm text-light-on-surface">
                  <input type="checkbox" name="extras[]" value="Meseros" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                  <span>Meseros</span>
                </label>
                <label class="flex items-center gap-2 rounded-xl border border-light-outline-variant bg-light-surface-container-low px-3 py-2 text-sm text-light-on-surface">
                  <input type="checkbox" name="extras[]" value="Comida" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                  <span>Comida</span>
                </label>
                <label class="flex items-center gap-2 rounded-xl border border-light-outline-variant bg-light-surface-container-low px-3 py-2 text-sm text-light-on-surface">
                  <input type="checkbox" name="extras[]" value="Inflables" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                  <span>Inflables</span>
                </label>
                <label class="flex items-center gap-2 rounded-xl border border-light-outline-variant bg-light-surface-container-low px-3 py-2 text-sm text-light-on-surface">
                  <input type="checkbox" name="extras[]" value="Música / Sonido" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                  <span>Música / Sonido</span>
                </label>
              </div>
            </div>
            <div class="sm:col-span-2 flex flex-col gap-1">
              <label for="manual-notes" class="font-label text-label-sm text-light-on-surface-variant">Notas del evento</label>
              <textarea id="manual-notes" name="notas" rows="2" placeholder="Tipo de evento o detalles adicionales..." class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary"></textarea>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 pt-2">
            <button id="cancel-manual-modal-btn" type="button" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-5 py-2.5 font-label text-label-lg hover:bg-light-surface-container-low">Cancelar</button>
            <button type="submit" class="rounded-full bg-light-primary text-light-on-primary px-6 py-2.5 font-label text-label-lg hover:bg-light-primary-container">Guardar y bloquear fecha</button>
          </div>
        </form>
      </div>
    </div>


    <!-- Add Admin Modal -->
    <div id="add-admin-modal" hidden class="fixed inset-0 z-50 flex items-center justify-center bg-light-scrim/50 p-4">
      <div role="dialog" aria-modal="true" class="w-full max-w-md rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-xl p-6 flex flex-col gap-5">
        <div class="flex items-start justify-between gap-4 border-b border-light-outline-variant pb-3">
          <div class="flex flex-col gap-0.5">
            <h2 class="font-headline text-headline-md text-light-on-surface">Nuevo administrador</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Crea una cuenta con acceso al panel.</p>
          </div>
          <button id="close-add-admin-btn" type="button" aria-label="Cerrar" class="w-9 h-9 rounded-full border border-light-outline-variant inline-flex items-center justify-center text-light-on-surface hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span></button>
        </div>
        <form method="POST" action="/admin/seguridad/usuarios" class="flex flex-col gap-4">
          @csrf
          <div class="flex flex-col gap-1"><label class="font-label text-label-sm text-light-on-surface-variant">Nombre completo *</label><input name="name" type="text" required class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md"></div>
          <div class="flex flex-col gap-1"><label class="font-label text-label-sm text-light-on-surface-variant">Correo *</label><input name="email" type="email" required class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md"></div>
          <div class="flex flex-col gap-1"><label class="font-label text-label-sm text-light-on-surface-variant">Usuario *</label><input name="username" type="text" required class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md"></div>
          <div class="flex flex-col gap-1"><label class="font-label text-label-sm text-light-on-surface-variant">Rol *</label>
            <select name="role" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-body text-body-md">
              <option value="Coordinador">Coordinador de eventos</option>
              <option value="Editor">Editor de sitio web</option>
              <option value="Propietario">Propietario (acceso total)</option>
            </select>
          </div>
          <div class="flex flex-col gap-1"><label class="font-label text-label-sm text-light-on-surface-variant">Contraseña inicial *</label><input name="password" type="password" required minlength="6" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-mono text-body-md"></div>
          <div class="flex items-center justify-end gap-3 pt-2">
            <button id="cancel-add-admin-btn" type="button" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-5 py-2.5 font-label text-label-lg hover:bg-light-surface-container-low">Cancelar</button>
            <button type="submit" class="rounded-full bg-light-primary text-light-on-primary px-6 py-2.5 font-label text-label-lg hover:bg-light-primary-container">Crear cuenta</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Change Password Modal -->
    <div id="password-modal" hidden class="fixed inset-0 z-50 flex items-center justify-center bg-light-scrim/50 p-4">
      <div role="dialog" aria-modal="true" class="w-full max-w-md rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-xl p-6 flex flex-col gap-5">
        <div class="flex items-start justify-between gap-4 border-b border-light-outline-variant pb-3">
          <div class="flex flex-col gap-0.5">
            <h2 class="font-headline text-headline-md text-light-on-surface">Cambiar contraseña</h2>
            <p id="password-modal-subtitle" class="font-body text-body-md text-light-on-surface-variant">Actualiza la clave de acceso.</p>
          </div>
          <button id="close-password-modal-btn" type="button" aria-label="Cerrar" class="w-9 h-9 rounded-full border border-light-outline-variant inline-flex items-center justify-center text-light-on-surface hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span></button>
        </div>
        <form id="change-password-form" method="POST" action="#" class="flex flex-col gap-4">
          @csrf
          <div class="flex flex-col gap-1"><label class="font-label text-label-sm text-light-on-surface-variant">Nueva contraseña *</label><input id="update-pass-input" name="password" type="password" required minlength="6" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-mono text-body-md"></div>
          <div class="flex flex-col gap-1"><label class="font-label text-label-sm text-light-on-surface-variant">Confirmar contraseña *</label><input id="update-pass-confirm" name="password_confirmation" type="password" required minlength="6" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-mono text-body-md"></div>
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
          <span class="font-body text-body-md text-light-on-surface-variant">· Administración de eventos</span>
        </div>
        <div class="flex items-center gap-6">
          <a href="/admin/imagenes" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Imágenes del sitio</a>
          <a href="/" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Ver sitio</a>
        </div>
      </div>
    </footer>
  </div>

  @php
    $months = ['enero'=>1,'febrero'=>2,'marzo'=>3,'abril'=>4,'mayo'=>5,'junio'=>6,'julio'=>7,'agosto'=>8,'septiembre'=>9,'setiembre'=>9,'octubre'=>10,'noviembre'=>11,'diciembre'=>12];
    $parse = function($fecha) use ($months) {
      if (!$fecha) return null;
      $s = mb_strtolower(trim($fecha));
      if (preg_match('/(\d{1,2})\s+de\s+([a-záéíóú]+)\s+de\s+(\d{4})/u', $s, $m)) {
        $mes = $months[$m[2]] ?? null;
        if ($mes) return sprintf('%04d-%02d-%02d', (int)$m[3], $mes, (int)$m[1]);
      }
      if (preg_match('/(\d{4})-(\d{2})-(\d{2})/', $s, $m)) return $m[0];
      return null;
    };
    $requests = $cotizaciones->map(function($c) use ($parse) {
      $iso = $c->fecha_evento_date ? $c->fecha_evento_date->format('Y-m-d') : $parse($c->fecha_evento);
      $parts = $iso ? explode('-', $iso) : null;
      return [
        'id' => $c->id,
        'name' => $c->nombre,
        'email' => $c->correo,
        'phone' => $c->telefono,
        'dateLabel' => $c->fecha_evento,
        'dateIso' => $iso,
        'year' => $parts ? (int)$parts[0] : null,
        'monthIndex' => $parts ? ((int)$parts[1] - 1) : null,
        'day' => $parts ? (int)$parts[2] : null,
        'guests' => $c->invitados,
        'extraTime' => $c->tiempo_extra ?: 'Sin tiempo extra',
        'extras' => $c->extras ? array_values(array_filter(array_map('trim', preg_split('/\s*,\s*/', $c->extras)))) : [],
        'notes' => $c->notas ?: '',
        'status' => $c->estado === 'en_progreso' ? 'pending' : ($c->estado === 'confirmada' ? 'confirmed' : ($c->estado === 'cancelada' ? 'cancelled' : 'archived')),
        'rawStatus' => $c->estado,
      ];
    })->values();
    $blocked = $blockedDates->map(function($b){
      return [
        'date' => $b->fecha->format('Y-m-d'),
        'motivo' => $b->motivo,
        'cotizacion_id' => $b->cotizacion_id,
      ];
    })->values();
  @endphp

  <script>
    (function () {
      var fullMonths = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
      var shortMonths = ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"];
      var weekdayNames = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
      var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

      var quoteRequests = @json($requests);
      var blockedList = @json($blocked);
      var bookedByDate = {};
      blockedList.forEach(function (b) { bookedByDate[b.date] = b.motivo || 'Fecha bloqueada'; });

      var today = new Date();
      var todayStr = today.getFullYear() + "-" + pad2(today.getMonth() + 1) + "-" + pad2(today.getDate());
      var currentYear = today.getFullYear();
      var currentMonthIndex = today.getMonth();
      var selectedDay = today.getDate();
      var activeFilter = "all";
      var searchQuery = "";

      var monthLabelEl = document.getElementById("admin-month-label");
      var gridEl = document.getElementById("admin-calendar-grid");
      var selectedTitleEl = document.getElementById("selected-day-title");
      var selectedStatusEl = document.getElementById("selected-day-status");
      var selectedNoteEl = document.getElementById("selected-day-note");
      var toggleIconEl = document.getElementById("toggle-day-icon");
      var toggleLabelEl = document.getElementById("toggle-day-label");
      var toggleDateInput = document.getElementById("toggle-day-date");
      var requestsListEl = document.getElementById("requests-list");
      var searchInputEl = document.getElementById("requests-search");
      var kpiPendingEl = document.getElementById("kpi-pending");
      var kpiConfirmedEl = document.getElementById("kpi-confirmed");
      var kpiFreeDaysEl = document.getElementById("kpi-free-days");
      var kpiAvgGuestsEl = document.getElementById("kpi-avg-guests");

      function pad2(n){ return n < 10 ? '0' + n : String(n); }
      function isoDate(y,m,d){ return y + '-' + pad2(m+1) + '-' + pad2(d); }
      function formatDate(year, monthIndex, day) { var d = new Date(year, monthIndex, day); return weekdayNames[d.getDay()] + " " + day + " " + shortMonths[monthIndex] + " " + year; }
      function formatDateIso(iso){ if(!iso) return 'Sin fecha'; var p=iso.split('-'); if(p.length!==3) return iso; return formatDate(parseInt(p[0],10), parseInt(p[1],10)-1, parseInt(p[2],10)); }

      function updateKPIs() {
        var pending = quoteRequests.filter(function (r) { return r.status === "pending"; }).length;
        var monthPrefix = currentYear + '-' + pad2(currentMonthIndex + 1) + '-';
        var bookedCount = Object.keys(bookedByDate).filter(function(k){ return k.indexOf(monthPrefix) === 0; }).length;
        var daysInMonth = new Date(currentYear, currentMonthIndex + 1, 0).getDate();
        var totalGuests = 0;
        quoteRequests.forEach(function (r) { totalGuests += String(r.guests) === "+500" ? 550 : (parseInt(r.guests, 10) || 0); });
        var avg = quoteRequests.length ? Math.round(totalGuests / quoteRequests.length) : 0;
        kpiPendingEl.textContent = String(pending);
        kpiConfirmedEl.textContent = String(bookedCount);
        kpiFreeDaysEl.textContent = String(Math.max(0, daysInMonth - bookedCount));
        kpiAvgGuestsEl.textContent = String(avg);
      }

      function renderCalendar() {
        var daysInMonth = new Date(currentYear, currentMonthIndex + 1, 0).getDate();
        var firstDow = new Date(currentYear, currentMonthIndex, 1).getDay();
        var startOffset = (firstDow + 6) % 7;
        if (selectedDay > daysInMonth) selectedDay = daysInMonth;
        monthLabelEl.textContent = fullMonths[currentMonthIndex] + " " + currentYear;
        gridEl.innerHTML = "";
        for (var i = 0; i < startOffset; i++) { var empty = document.createElement("div"); empty.className = "h-10"; gridEl.appendChild(empty); }
        for (var day = 1; day <= daysInMonth; day++) {
          var iso = isoDate(currentYear, currentMonthIndex, day);
          var isPast = iso < todayStr;
          var isBooked = Boolean(bookedByDate[iso]);
          var isSelected = day === selectedDay;
          var btn = document.createElement("button");
          btn.type = "button";
          btn.textContent = String(day);
          if (isPast) {
            btn.className = "h-10 rounded-full font-mono text-label-lg tabular-nums bg-light-surface-container-low text-light-outline-variant opacity-50 " + (isBooked ? "line-through " : "") + (isSelected ? "ring-2 ring-light-outline-variant" : "");
          } else if (isSelected) {
            btn.className = "h-10 rounded-full font-mono text-label-lg tabular-nums bg-light-primary text-light-on-primary shadow-sm";
          } else if (isBooked) {
            btn.className = "h-10 rounded-full font-mono text-label-lg tabular-nums bg-light-error-container text-light-on-error-container hover:opacity-90";
          } else {
            btn.className = "h-10 rounded-full font-mono text-label-lg tabular-nums bg-light-surface-container-low text-light-primary border border-light-outline-variant hover:border-light-primary hover:bg-light-surface-container";
          }
          btn.addEventListener("click", (function (d) { return function () { selectedDay = d; renderCalendar(); updateInspector(); }; })(day));
          gridEl.appendChild(btn);
        }
      }

      function updateInspector() {
        var iso = isoDate(currentYear, currentMonthIndex, selectedDay);
        var note = bookedByDate[iso];
        var isPast = iso < todayStr;
        selectedTitleEl.textContent = formatDate(currentYear, currentMonthIndex, selectedDay);
        toggleDateInput.value = iso;
        var toggleBtn = document.getElementById('toggle-day-lock-btn');
        if (note) {
          selectedStatusEl.textContent = "Ocupado";
          selectedStatusEl.className = "rounded-full bg-light-error-container text-light-on-error-container px-3 py-1 font-label text-label-sm";
          selectedNoteEl.textContent = note;
          toggleIconEl.textContent = "lock_open";
          toggleLabelEl.textContent = "Liberar fecha";
          toggleBtn.disabled = false;
          toggleBtn.classList.remove('opacity-50','pointer-events-none');
        } else if (isPast) {
          selectedStatusEl.textContent = "Fecha pasada";
          selectedStatusEl.className = "rounded-full bg-light-surface-container-high text-light-on-surface-variant px-3 py-1 font-label text-label-sm";
          selectedNoteEl.textContent = "Esta fecha ya pasó. No se puede bloquear.";
          toggleIconEl.textContent = "lock";
          toggleLabelEl.textContent = "Fecha pasada";
          toggleBtn.disabled = true;
          toggleBtn.classList.add('opacity-50','pointer-events-none');
        } else {
          selectedStatusEl.textContent = "Disponible";
          selectedStatusEl.className = "rounded-full bg-light-secondary-container text-light-on-secondary-container px-3 py-1 font-label text-label-sm";
          selectedNoteEl.textContent = "Sin evento asignado. Puedes bloquear esta fecha manualmente si recibiste apartado directo.";
          toggleIconEl.textContent = "lock";
          toggleLabelEl.textContent = "Bloquear fecha";
          toggleBtn.disabled = false;
          toggleBtn.classList.remove('opacity-50','pointer-events-none');
        }
      }

      function postAction(url, data) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        var token = document.createElement('input'); token.type='hidden'; token.name='_token'; token.value=csrf; form.appendChild(token);
        Object.keys(data).forEach(function(k){ var i=document.createElement('input'); i.type='hidden'; i.name=k; i.value=data[k]; form.appendChild(i); });
        document.body.appendChild(form);
        form.submit();
      }

      function escapeHtml(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }

      function renderRequests() {
        var filtered = quoteRequests.filter(function (req) {
          var matchesFilter = activeFilter === "all" || req.status === activeFilter;
          var q = searchQuery.trim().toLowerCase();
          var dateStr = (req.dateLabel || formatDateIso(req.dateIso)).toLowerCase();
          var matchesQuery = !q || (req.name||'').toLowerCase().indexOf(q) !== -1 || dateStr.indexOf(q) !== -1 || (req.phone||'').toLowerCase().indexOf(q) !== -1 || (req.email||'').toLowerCase().indexOf(q) !== -1;
          return matchesFilter && matchesQuery;
        });

        requestsListEl.innerHTML = "";
        if (filtered.length === 0) {
          var emptyBox = document.createElement("div");
          emptyBox.className = "rounded-xl border border-light-outline-variant bg-light-surface-container-low p-6 text-center font-body text-body-md text-light-on-surface-variant";
          emptyBox.textContent = "No hay solicitudes que coincidan con este filtro.";
          requestsListEl.appendChild(emptyBox);
          return;
        }

        filtered.forEach(function (req) {
          var card = document.createElement("div");
          card.className = "rounded-xl border border-light-outline-variant bg-light-surface-container-low p-5 flex flex-col gap-3.5";
          var statusBadge = req.status === "confirmed"
            ? '<span class="rounded-full bg-light-secondary-container text-light-on-secondary-container px-3 py-1 font-label text-label-sm">Confirmada</span>'
            : (req.status === "archived"
              ? '<span class="rounded-full bg-light-surface-container-highest text-light-on-surface-variant px-3 py-1 font-label text-label-sm">Archivada</span>'
              : (req.status === "cancelled"
                ? '<span class="rounded-full bg-light-error-container text-light-on-error-container px-3 py-1 font-label text-label-sm">Cancelada</span>'
                : '<span class="rounded-full bg-light-surface-container text-light-primary px-3 py-1 font-label text-label-sm">Pendiente</span>'));
          var extrasHtml = (req.extras && req.extras.length > 0)
            ? req.extras.map(function (ex) { return '<span class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-0.5 font-label text-label-sm text-light-on-surface">' + escapeHtml(ex) + "</span>"; }).join("")
            : '<span class="font-body text-label-sm text-light-on-surface-variant">Sin extras</span>';
          var cleanPhone = "52" + String(req.phone || '').replace(/\D/g, "");
          var dateText = req.dateLabel || formatDateIso(req.dateIso);
          var waReply = "Hola " + req.name + ", recibimos tu solicitud en Rancho La Chula para el " + dateText + " (" + req.guests + " invitados). Con gusto te compartimos la cotización.";

          var dateIso = req.dateIso || '';
          var isPast = dateIso && dateIso < todayStr;
          var actionsHtml = '';

          if (req.status === 'pending') {
            actionsHtml += '<button type="button" data-action="confirm" data-id="' + req.id + '" class="inline-flex items-center gap-1.5 rounded-full bg-light-primary text-light-on-primary px-4 py-1.5 font-label text-label-sm hover:bg-light-primary-container transition-colors"><span class="material-symbols-outlined text-label-lg" aria-hidden="true">check_circle</span><span>Confirmar y bloquear fecha</span></button>';
            actionsHtml += '<button type="button" data-action="cancel" data-id="' + req.id + '" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-error hover:text-light-error transition-colors"><span class="material-symbols-outlined text-label-lg" aria-hidden="true">cancel</span><span>Cancelar</span></button>';
          } else if (req.status === 'confirmed') {
            actionsHtml += '<button type="button" data-action="cancel" data-id="' + req.id + '" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-error hover:text-light-error transition-colors"><span class="material-symbols-outlined text-label-lg" aria-hidden="true">cancel</span><span>Cancelar evento</span></button>';
          } else if (req.status === 'archived') {
            if (isPast) {
              actionsHtml += '<button type="button" data-action="delete" data-id="' + req.id + '" class="inline-flex items-center gap-1.5 rounded-full bg-light-error-container text-light-on-error-container px-4 py-1.5 font-label text-label-sm hover:opacity-90 transition-colors"><span class="material-symbols-outlined text-label-lg" aria-hidden="true">delete</span><span>Eliminar definitivamente</span></button>';
            } else {
              actionsHtml += '<span class="font-label text-label-sm text-light-on-surface-variant">Solo se puede eliminar cuando la fecha del evento ya pasó.</span>';
            }
          } else { // cancelled
            actionsHtml += '<button type="button" data-action="reactivate" data-id="' + req.id + '" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-primary hover:text-light-primary transition-colors"><span class="material-symbols-outlined text-label-lg" aria-hidden="true">restart_alt</span><span>Reactivar</span></button>';
            actionsHtml += '<button type="button" data-action="archive" data-id="' + req.id + '" class="inline-flex items-center gap-1.5 rounded-full bg-light-surface-container-high text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:bg-light-surface-container-highest transition-colors"><span class="material-symbols-outlined text-label-lg" aria-hidden="true">archive</span><span>Archivar</span></button>';
          }

          var waHtml = '';
          if (req.status !== 'archived') {
            waHtml = '<a href="https://wa.me/' + cleanPhone + "?text=" + encodeURIComponent(waReply) + '" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full bg-light-secondary text-light-on-secondary px-4 py-1.5 font-label text-label-sm hover:opacity-95 transition-opacity"><span class="material-symbols-outlined text-label-lg" aria-hidden="true">chat</span><span>Responder WhatsApp</span></a>';
          }

          card.innerHTML =
            '<div class="flex flex-wrap items-start justify-between gap-2">' +
              '<div class="flex flex-col">' +
                '<span class="font-title text-title-md text-light-on-surface">' + escapeHtml(req.name) + "</span>" +
                '<span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">' + escapeHtml(req.phone) + " · " + escapeHtml(req.email) + "</span>" +
              "</div>" + statusBadge +
            "</div>" +
            '<div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-body-md font-body">' +
              '<div class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant px-3 py-2 flex items-center gap-2"><span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">event</span><span class="font-mono text-label-sm text-light-on-surface tabular-nums">' + escapeHtml(dateText) + "</span></div>" +
              '<div class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant px-3 py-2 flex items-center gap-2"><span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">groups</span><span class="font-mono text-label-sm text-light-on-surface tabular-nums">' + escapeHtml(String(req.guests)) + ' inv.</span></div>' +
              '<div class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant px-3 py-2 flex items-center gap-2"><span class="material-symbols-outlined text-title-md text-light-secondary" aria-hidden="true">schedule</span><span class="font-mono text-label-sm text-light-on-surface tabular-nums">' + escapeHtml(req.extraTime) + "</span></div>" +
            "</div>" +
            '<div class="flex flex-wrap items-center gap-1.5">' + extrasHtml + "</div>" +
            (req.notes ? '<p class="font-body text-body-md text-light-on-surface-variant">' + escapeHtml(req.notes) + "</p>" : "") +
            '<div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-light-outline-variant">' +
              '<div class="flex flex-wrap items-center gap-2">' + actionsHtml + waHtml + "</div>" +
            "</div>";
          requestsListEl.appendChild(card);
        });

        requestsListEl.querySelectorAll("button[data-action]").forEach(function (btn) {
          btn.addEventListener("click", function () {
            var id = btn.getAttribute("data-id");
            var action = btn.getAttribute("data-action");
            if (action === "confirm") {
              if (!confirm('¿Seguro que quieres confirmar este evento? Se bloqueará la fecha.')) return;
              postAction('/admin/cotizaciones/' + id + '/estado', { estado: 'confirmada' });
            }
            if (action === "cancel") {
              if (!confirm('¿Seguro que quieres cancelar este evento?')) return;
              postAction('/admin/cotizaciones/' + id + '/estado', { estado: 'cancelada' });
            }
            if (action === "reactivate") {
              postAction('/admin/cotizaciones/' + id + '/estado', { estado: 'en_progreso' });
            }
            if (action === "archive") {
              postAction('/admin/cotizaciones/' + id + '/estado', { estado: 'archivada' });
            }
            if (action === "delete") {
              if (!confirm('¿Seguro que quieres eliminar este evento definitivamente? Esta acción no se puede deshacer.')) return;
              postAction('/admin/cotizaciones/' + id + '/eliminar', {});
            }
          });
        });
      }

      document.getElementById("admin-prev-month").addEventListener("click", function () { currentMonthIndex -= 1; if (currentMonthIndex < 0) { currentMonthIndex = 11; currentYear -= 1; } selectedDay = 1; renderCalendar(); updateInspector(); updateKPIs(); });
      document.getElementById("admin-next-month").addEventListener("click", function () { currentMonthIndex += 1; if (currentMonthIndex > 11) { currentMonthIndex = 0; currentYear += 1; } selectedDay = 1; renderCalendar(); updateInspector(); updateKPIs(); });

      document.querySelectorAll(".filter-tab").forEach(function (tab) {
        tab.addEventListener("click", function () {
          activeFilter = tab.getAttribute("data-filter");
          document.querySelectorAll(".filter-tab").forEach(function (t) {
            var active = t === tab;
            t.setAttribute("aria-pressed", active ? "true" : "false");
            t.className = active
              ? "filter-tab rounded-full bg-light-primary text-light-on-primary px-4 py-1.5 font-label text-label-sm"
              : "filter-tab rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-primary";
          });
          renderRequests();
        });
      });

      searchInputEl.addEventListener("input", function () { searchQuery = searchInputEl.value; renderRequests(); });

      var modalEl = document.getElementById("manual-modal");
      document.getElementById("open-manual-modal-btn").addEventListener("click", function () {
        var iso = isoDate(currentYear, currentMonthIndex, selectedDay);
        var dateInput = document.getElementById('manual-date');
        if (dateInput && !dateInput.value) dateInput.value = iso;
        modalEl.hidden = false;
      });
      document.getElementById("close-manual-modal-btn").addEventListener("click", function () { modalEl.hidden = true; });
      document.getElementById("cancel-manual-modal-btn").addEventListener("click", function () { modalEl.hidden = true; });
      modalEl.addEventListener('click', function(e){ if(e.target === modalEl) modalEl.hidden = true; });

      renderCalendar();
      updateInspector();
      renderRequests();
      updateKPIs();
    })();
  </script>

  @php
    $logsJson = $logs->map(function($l){
      return [
        'id' => $l->id,
        'user' => $l->name ?: ($l->username ?: 'Desconocido'),
        'email' => $l->username ?: '',
        'status' => $l->successful ? 'success' : 'failed',
        'date' => $l->created_at ? $l->created_at->format('d/m/Y H:i') : '',
        'device' => $l->user_agent ? \Illuminate\Support\Str::limit($l->user_agent, 40) : 'N/D',
        'ip' => $l->ip ?: 'N/D',
      ];
    })->values();
  @endphp
  <script>
    (function(){
      var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-admin-tab]'));
      var panels = Array.prototype.slice.call(document.querySelectorAll('[data-admin-panel]'));
      function showTab(name){
        panels.forEach(function(p){
          var on = p.getAttribute('data-admin-panel') === name;
          p.classList.toggle('hidden', !on);
          p.classList.toggle('flex', on);
        });
        tabs.forEach(function(t){
          var on = t.getAttribute('data-admin-tab') === name;
          t.classList.toggle('text-light-primary', on);
          t.classList.toggle('border-light-primary', on);
          t.classList.toggle('text-light-on-surface-variant', !on);
          t.classList.toggle('border-transparent', !on);
        });
        if(name === 'seguridad') { renderLogs(); }
      }
      tabs.forEach(function(t){ t.addEventListener('click', function(){ showTab(t.getAttribute('data-admin-tab')); history.replaceState(null,'','#'+t.getAttribute('data-admin-tab')); }); });

      // logs
      var loginLogs = @json($logsJson);
      var activeLogFilter = 'all';
      var logSearchQuery = '';
      var logsListEl = document.getElementById('login-logs-list');
      var logSearchEl = document.getElementById('log-search');
      function escapeHtml(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }
      function renderLogs(){
        if(!logsListEl) return;
        var q = logSearchQuery.trim().toLowerCase();
        var filtered = loginLogs.filter(function(log){
          var matchesFilter = activeLogFilter === 'all' || log.status === activeLogFilter;
          var hay = (log.user + ' ' + log.email + ' ' + log.ip + ' ' + log.device).toLowerCase();
          return matchesFilter && (!q || hay.indexOf(q) !== -1);
        });
        logsListEl.innerHTML = '';
        if(filtered.length === 0){
          logsListEl.innerHTML = '<div class="rounded-xl border border-light-outline-variant bg-light-surface-container-low p-6 text-center font-body text-body-md text-light-on-surface-variant">No hay registros de acceso con ese filtro.</div>';
          return;
        }
        filtered.forEach(function(log){
          var row = document.createElement('div');
          row.className = 'rounded-xl border border-light-outline-variant bg-light-surface-container-low p-4 flex flex-col gap-2';
          var badge = log.status === 'success'
            ? '<span class="rounded-full bg-light-secondary-container text-light-on-secondary-container px-2.5 py-0.5 font-label text-label-sm">Exitoso</span>'
            : '<span class="rounded-full bg-light-error-container text-light-on-error-container px-2.5 py-0.5 font-label text-label-sm">Fallido</span>';
          row.innerHTML = '<div class="flex items-center justify-between gap-2"><div class="flex flex-col"><span class="font-title text-title-md text-light-on-surface">'+escapeHtml(log.user)+'</span><span class="font-mono text-label-sm text-light-on-surface-variant">'+escapeHtml(log.email)+'</span></div>'+badge+'</div><div class="flex flex-wrap items-center justify-between gap-2 text-label-sm font-mono text-light-on-surface-variant tabular-nums pt-1 border-t border-light-outline-variant"><span>'+escapeHtml(log.date)+'</span><span>'+escapeHtml(log.device)+' · IP '+escapeHtml(log.ip)+'</span></div>';
          logsListEl.appendChild(row);
        });
      }
      document.querySelectorAll('.log-filter-tab').forEach(function(tab){
        tab.addEventListener('click', function(){
          activeLogFilter = tab.getAttribute('data-log-filter');
          document.querySelectorAll('.log-filter-tab').forEach(function(t){
            var active = t === tab;
            t.setAttribute('aria-pressed', active ? 'true' : 'false');
            t.className = active ? 'log-filter-tab rounded-full bg-light-primary text-light-on-primary px-4 py-1.5 font-label text-label-sm' : 'log-filter-tab rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-1.5 font-label text-label-sm hover:border-light-primary';
          });
          renderLogs();
        });
      });
      if(logSearchEl){ logSearchEl.addEventListener('input', function(){ logSearchQuery = logSearchEl.value; renderLogs(); }); }

      // modals
      var addModal = document.getElementById('add-admin-modal');
      var passModal = document.getElementById('password-modal');
      var passForm = document.getElementById('change-password-form');
      function bindModal(modal, openId, closeIds){
        var open = openId ? document.getElementById(openId) : null;
        if(open) open.addEventListener('click', function(){ modal.hidden = false; });
        closeIds.forEach(function(id){ var el=document.getElementById(id); if(el) el.addEventListener('click', function(){ modal.hidden = true; }); });
        if(modal) modal.addEventListener('click', function(e){ if(e.target === modal) modal.hidden = true; });
      }
      bindModal(addModal, 'open-add-admin-btn', ['close-add-admin-btn','cancel-add-admin-btn']);
      bindModal(passModal, null, ['close-password-modal-btn','cancel-password-modal-btn']);
      document.querySelectorAll('[data-change-pass]').forEach(function(btn){
        btn.addEventListener('click', function(){
          var id = btn.getAttribute('data-change-pass');
          var name = btn.getAttribute('data-name') || '';
          var email = btn.getAttribute('data-email') || '';
          document.getElementById('password-modal-subtitle').textContent = 'Cuenta: ' + name + ' (' + email + ')';
          passForm.action = '/admin/seguridad/usuarios/' + id + '/password';
          passForm.reset();
          passModal.hidden = false;
        });
      });

      if (location.hash === '#seguridad') showTab('seguridad');
      renderLogs();
    })();
  </script>
</body>
</html>
