@php
  $siteImages = [];
  $siteImagesPath = storage_path('app/site-images.json');
  if (file_exists($siteImagesPath)) {
    $siteImages = json_decode(file_get_contents($siteImagesPath), true) ?: [];
  }
  $palapaImage = $siteImages['palapa'] ?? '/Imagenes/Gallery/Palapa.jpeg';
  $jardinImage = $siteImages['jardin'] ?? '/Imagenes/Hero/1.jpeg';
  $juegosImage = $siteImages['juegos'] ?? '/Imagenes/Gallery/Juegos.jpeg';
  $banosImage = $siteImages['banos'] ?? '/Imagenes/Hero/3.jpeg';
  $cocinaImage = $siteImages['cocina'] ?? '/Imagenes/Hero/4.jpeg';
  $canchaImage = $siteImages['cancha'] ?? '/Imagenes/Gallery/Cancha.jpeg';
  $galleryCaptions = $siteImages['gallery_captions'] ?? [];
@endphp
<!DOCTYPE html><html lang="es"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rancho La Chula — Salón Campestre para Eventos</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'light-primary': '#882D15',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#A8442A',
        'light-on-primary-container': '#FFD9CF',
        'light-secondary': '#2D6953',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#B1F0D4',
        'light-on-secondary-container': '#336F59',
        'light-tertiary': '#005461',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#006E7F',
        'light-on-tertiary-container': '#A3EDFF',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#FFF8F6',
        'light-on-background': '#231917',
        'light-surface': '#FFF8F6',
        'light-surface-dim': '#EAD6D1',
        'light-surface-bright': '#FFF8F6',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#FFF1ED',
        'light-surface-container': '#FEE9E5',
        'light-surface-container-high': '#F8E4DF',
        'light-surface-container-highest': '#F2DED9',
        'light-on-surface': '#231917',
        'light-surface-variant': '#FADCD5',
        'light-on-surface-variant': '#56423D',
        'light-outline': '#8A726C',
        'light-outline-variant': '#DDC0B9',
        'light-inverse-surface': '#3A2E2B',
        'light-inverse-on-surface': '#FFEDE9',
        'light-inverse-primary': '#FFB4A2',
        'light-shadow': '#000000',
        'light-scrim': '#000000',
        'dark-primary': '#FFB4A2',
        'dark-on-primary': '#611200',
        'dark-primary-container': '#A8442A',
        'dark-on-primary-container': '#FFD9CF',
        'dark-secondary': '#96D3B8',
        'dark-on-secondary': '#003828',
        'dark-secondary-container': '#0F513C',
        'dark-on-secondary-container': '#85C2A7',
        'dark-tertiary': '#82D2E5',
        'dark-on-tertiary': '#00363F',
        'dark-tertiary-container': '#006E7F',
        'dark-on-tertiary-container': '#A3EDFF',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-error-container': '#93000A',
        'dark-on-error-container': '#FFDAD6',
        'dark-background': '#1B110F',
        'dark-on-background': '#F2DED9',
        'dark-surface': '#1B110F',
        'dark-surface-dim': '#1B110F',
        'dark-surface-bright': '#433633',
        'dark-surface-container-lowest': '#150C0A',
        'dark-surface-container-low': '#231917',
        'dark-surface-container': '#281D1A',
        'dark-surface-container-high': '#332725',
        'dark-surface-container-highest': '#3E322F',
        'dark-on-surface': '#F2DED9',
        'dark-surface-variant': '#56423D',
        'dark-on-surface-variant': '#DDC0B9',
        'dark-outline': '#A58B85',
        'dark-outline-variant': '#56423D',
        'dark-inverse-surface': '#F2DED9',
        'dark-inverse-on-surface': '#3A2E2B',
        'dark-inverse-primary': '#A13F25',
        'dark-shadow': '#000000',
        'dark-scrim': '#000000',
      },
      borderRadius: {
        'sm': '6px',
        'DEFAULT': '12px',
        'md': '16px',
        'lg': '20px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Playfair Display"', 'sans-serif'],
        'headline': ['"Playfair Display"', 'sans-serif'],
        'title': ['"Poppins"', 'sans-serif'],
        'body': ['"Poppins"', 'sans-serif'],
        'label': ['"Poppins"', 'sans-serif'],
        'mono': ['"Spline Sans Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['52px', { lineHeight: '60px', letterSpacing: '-0.75px', fontWeight: '700' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '700' }],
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
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '220ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&amp;family=Poppins:wght@400;500;600;700&amp;family=Spline+Sans+Mono:wght@500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    .hero-track {
      transition: transform 1.4s cubic-bezier(0.22, 1, 0.36, 1);
      will-change: transform;
    }
      html { scroll-padding-top: 4rem; scroll-behavior: smooth; }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Top Navigation -->
    <header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-6 lg:px-12 h-14 md:h-16 flex items-center justify-between gap-6">
        <a href="/" class="inline-flex items-center gap-3">
          <img src="/Imagenes/logoRC.png" alt="Rancho La Chula" class="h-[48px] md:h-[56px] w-auto">
          <span class="font-label text-label-lg font-semibold text-light-on-surface">Rancho La Chula</span>
        </a>

                <nav aria-label="Navegación principal" class="hidden md:flex items-center gap-8" id="main-nav">
          <a href="#inicio" data-nav-link class="nav-link font-label text-label-lg text-light-primary border-b-2 border-light-primary pb-0.5">Inicio</a>
          <a href="#espacios" data-nav-link class="nav-link font-label text-label-lg text-light-on-surface-variant border-b-2 border-transparent pb-0.5 hover:text-light-primary transition-colors duration-150">Espacios</a>
          <a href="#incluye" data-nav-link class="nav-link font-label text-label-lg text-light-on-surface-variant border-b-2 border-transparent pb-0.5 hover:text-light-primary transition-colors duration-150">Qué incluye</a>
          <a href="#galeria" data-nav-link class="nav-link font-label text-label-lg text-light-on-surface-variant border-b-2 border-transparent pb-0.5 hover:text-light-primary transition-colors duration-150">Galería</a>
          <a href="#ubicacion" data-nav-link class="nav-link font-label text-label-lg text-light-on-surface-variant border-b-2 border-transparent pb-0.5 hover:text-light-primary transition-colors duration-150">Ubicación</a>
          <a href="/disponibilidad" class="font-label text-label-lg text-light-on-surface-variant border-b-2 border-transparent pb-0.5 hover:text-light-primary transition-colors duration-150">Disponibilidad</a>
        </nav>

        <button id="mobile-menu-btn" type="button" aria-label="Abrir menú" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface">
          <span class="material-symbols-outlined" aria-hidden="true">menu</span>
        </button>
        <a href="https://wa.me/522281276797?text=Hola%2C%20me%20interesa%20cotizar%20un%20evento%20en%20Rancho%20La%20Chula." target="_blank" rel="noopener noreferrer" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="hidden sm:inline-flex items-center justify-center gap-2 rounded-full bg-light-secondary text-light-on-secondary px-5 py-2.5 font-label text-label-lg shadow-sm transition-colors duration-150 hover:opacity-95">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
          <span data-design-text-token="label-lg">Escribir por WhatsApp</span>
        </a>
      </div>
      <div id="mobile-menu" class="hidden md:hidden border-t border-light-outline-variant bg-light-surface-container-lowest">
                <nav class="max-w-7xl mx-auto px-6 py-4 flex flex-col gap-3" aria-label="Navegación móvil">
          <a href="#inicio" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary">Inicio</a>
          <a href="#espacios" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary">Espacios</a>
          <a href="#incluye" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary">Qué incluye</a>
          <a href="#galeria" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary">Galería</a>
          <a href="#ubicacion" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary">Ubicación</a>
          <a href="/disponibilidad" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary">Disponibilidad</a>
          <a href="https://wa.me/522281276797?text=Hola%2C%20me%20interesa%20cotizar%20un%20evento%20en%20Rancho%20La%20Chula." target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-full bg-light-secondary text-light-on-secondary px-5 py-2.5 font-label text-label-lg shadow-sm mt-2">WhatsApp</a>
        </nav>
      </div>
    </header>

    <main class="flex-1">
      <!-- Full-Bleed Hero Slideshow + Floating Reservation Card -->
      <section id="inicio" class="relative min-h-[660px] lg:min-h-[700px] flex items-center overflow-hidden bg-light-on-surface">
        <!-- Smooth Horizontal Sliding Ranch Background Photos -->
        <!-- Para cambiar las fotos: sube tus imágenes a public/Imagenes/Hero/ (1.jpg, 2.jpg, 3.jpg, ...) y actualiza los src de abajo -->
        <div id="hero-slides" class="absolute inset-0 overflow-hidden bg-light-on-surface">
                    <div id="hero-track" class="hero-track flex h-full w-full" style="transform: translateX(0%);">
            <img src="/Imagenes/Hero/2.jpeg" alt="Foto de Rancho La Chula" class="w-full h-full flex-shrink-0 object-cover">
            <img src="/Imagenes/Hero/3.jpeg" alt="Foto de Rancho La Chula" class="w-full h-full flex-shrink-0 object-cover">
            <img src="/Imagenes/Hero/4.jpeg" alt="Foto de Rancho La Chula" class="w-full h-full flex-shrink-0 object-cover">
            <img src="/Imagenes/Hero/2.jpeg" alt aria-hidden="true" class="w-full h-full flex-shrink-0 object-cover">
          </div>
        </div>

        <!-- Editorial Gradient Scrim for Legibility -->
        <div class="absolute inset-0 z-[3] bg-gradient-to-r from-black/75 via-black/45 to-black/25 pointer-events-none"></div>

        <!-- Foreground Content Grid -->
        <div class="relative z-10 max-w-7xl mx-auto w-full px-6 lg:px-12 py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

          <!-- Left Column: Headline & Slideshow Controls -->
          <div class="lg:col-span-7 flex flex-col gap-6 text-white">
            <div class="inline-flex items-center gap-2 self-start rounded-full bg-black/45 border border-white/25 backdrop-blur-sm px-4 py-1.5">
              <span class="material-symbols-outlined text-label-lg text-white" aria-hidden="true">wb_sunny</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-white">· Salón campestre para eventos ·</span>
            </div>

            <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-lg" class="font-display text-display-lg-mobile md:text-display-lg text-white text-balance drop-shadow-sm">
              Salón Campestre Rancho La Chula
            </h1>

            <p data-component-id="typography-body" data-component-type="typography" data-component-variant="body" data-design-text-token="body-lg" class="font-body text-body-lg text-white/90 text-pretty max-w-xl">
              Amplio jardín empastado, andador de piedra y palapa techada para bodas, XV años y celebraciones al aire libre.
            </p>

            <!-- Slide Caption + Controls -->
            <div class="flex flex-wrap items-center gap-4 pt-2">
              <div class="inline-flex items-center gap-2 rounded-full bg-black/45 border border-white/25 backdrop-blur-sm px-3.5 py-2">
                <button id="prev-slide-btn" type="button" aria-label="Foto anterior" class="w-7 h-7 rounded-full inline-flex items-center justify-center text-white hover:bg-white/20 transition-colors">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                </button>
                <div class="flex items-center gap-1.5 px-1" id="slide-dots">
                  <button type="button" data-slide="0" aria-label="Ver foto 1" class="slide-dot w-6 h-2 rounded-full bg-white transition-all duration-500"></button>
                  <button type="button" data-slide="1" aria-label="Ver foto 2" class="slide-dot w-2 h-2 rounded-full bg-white/45 hover:bg-white/75 transition-all duration-500"></button>
                  <button type="button" data-slide="2" aria-label="Ver foto 3" class="slide-dot w-2 h-2 rounded-full bg-white/45 hover:bg-white/75 transition-all duration-500"></button>
                </div>
                <button id="next-slide-btn" type="button" aria-label="Siguiente foto" class="w-7 h-7 rounded-full inline-flex items-center justify-center text-white hover:bg-white/20 transition-colors">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </button>
              </div>
              <span id="slide-caption" data-design-text-token="label-sm" class="font-label text-label-sm text-white/90 transition-opacity duration-700">Jardín principal, andador de piedra y palapa</span>
            </div>
          </div>

          <!-- Right Column: Floating White Reservation Card (Inspired by Reference) -->
          <div class="lg:col-span-5 flex justify-end">
            <div class="w-full max-w-md rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-xl overflow-hidden flex flex-col">
              <div class="p-7 lg:p-8 flex flex-col gap-5">
                <div class="flex items-center justify-between gap-3">
                  <h2 data-design-text-token="headline-md" class="font-headline text-title-lg tracking-wide uppercase text-light-on-surface">
                    COTIZA HOY MISMO
                  </h2>
                </div>

                <!-- Date Input -->
                <div class="flex flex-col gap-1 border-b border-light-outline-variant pb-2">
                  <label for="hero-date-input" data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant">
                    Fecha del evento
                  </label>
                  <input id="hero-date-input" type="date" value="2026-12-19" min="" class="w-full border-0 bg-transparent p-0 font-mono text-body-md text-light-on-surface tabular-nums focus:ring-0">
                </div>

                <!-- Guest Capacity Select -->
                <div class="flex flex-col gap-1 border-b border-light-outline-variant pb-2">
                  <label for="hero-guests-select" data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant">
                    Número de invitados
                  </label>
                  <select id="hero-guests-select" class="w-full border-0 bg-transparent p-0 font-body text-body-md text-light-on-surface focus:ring-0">
                    <option value="50">50 invitados</option>
                    <option value="100">100 invitados</option>
                    <option value="150" selected>150 invitados</option>
                    <option value="200">200 invitados</option>
                    <option value="250">250 invitados</option>
                    <option value="300">300 invitados</option>
                    <option value="350">350 invitados</option>
                    <option value="400">400 invitados</option>
                    <option value="450">450 invitados</option>
                    <option value="500">500 invitados</option>
                    <option value="+500">+500 invitados</option>
                  </select>
                </div>

                <!-- Included Schedule Summary -->
                <div class="flex items-center justify-between gap-2 text-body-md font-body pt-1">
                  <span class="text-light-on-surface-variant">Tiempo incluido</span>
                  <span data-design-text-token="mono-md" class="font-mono text-mono-md text-light-primary tabular-nums">8 hrs + 3 hrs prep.</span>
                </div>
              </div>

              <!-- Dark Bottom Action Bar (Matching Reference Card) -->
              <a id="hero-whatsapp-cta" href="/disponibilidad" class="w-full bg-light-on-surface text-light-surface hover:bg-light-primary transition-colors duration-state-change py-4 px-6 flex items-center justify-center gap-2 font-label text-label-lg tracking-wider uppercase">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                <span id="hero-cta-label">Continuar en calendario</span>
              </a>
            </div>
          </div>

        </div>
      </section>

      <!-- Espacios del Rancho -->
      <section id="espacios" class="bg-light-surface-container-low border-t border-light-outline-variant py-14">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col gap-8">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="flex flex-col gap-2 max-w-2xl">
              <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                Espacios pensados para celebrar sin prisas
              </h2>
              <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                Cada rincón de nuestro salón campestre combina áreas verdes abiertas con la comodidad de una palapa cubierta.
              </p>
            </div>
            <a href="/disponibilidad" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="self-start md:self-auto inline-flex items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-6 py-3 font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container-low">
              <span data-design-text-token="label-lg">Ver disponibilidad</span>
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-stretch">
            <!-- Feature Space 1: Palapa (7 cols) -->
            <article class="md:col-span-7 h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
              <img src="{{ $palapaImage }}" alt="Palapa techada principal de Rancho La Chula" class="w-full h-72 object-cover">
              <div class="p-6 flex flex-col gap-2 flex-1 justify-between">
                <div class="flex flex-col gap-2">
                  <div class="flex items-center justify-between gap-2">
                    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Palapa</h3>
                    <span data-design-text-token="label-sm" class="rounded-full bg-light-surface-container text-light-primary px-3 py-1 font-label text-label-sm">Hasta 150 personas</span>
                  </div>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">
                    Estructura amplia con piso firme, iluminación cálida y vista directa al jardín para montar banquete, pista de baile y mesa principal sin preocuparte por el clima.
                  </p>
                </div>
              </div>
            </article>

            <!-- Feature Space 2: Garden Lawn (5 cols) -->
            <article class="md:col-span-5 h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
              <img src="{{ $jardinImage }}" alt="Jardín de Rancho La Chula" class="w-full h-72 object-cover">
              <div class="p-6 flex flex-col gap-2 flex-1 justify-between">
                <div class="flex flex-col gap-2">
                  <div class="flex items-center justify-between gap-2">
                    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Jardín</h3>
                    <span data-design-text-token="label-sm" class="rounded-full bg-light-secondary-container text-light-on-secondary-container px-3 py-1 font-label text-label-sm">Hasta 400 personas</span>
                  </div>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">
                    Prado verde conectado al andador de piedra, ideal para ceremonias civiles, coctel de bienvenida, inflables o carpa adicional.
                  </p>
                </div>
              </div>
            </article>
            </article>

            <article class="md:col-span-3 h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
              <img src="{{ $juegosImage }}" alt="Zona de juegos de Rancho La Chula" class="w-full h-52 object-cover">
              <div class="p-5 flex flex-col gap-2 flex-1">
                <h3 class="font-title text-title-md text-light-on-surface">Zona de juegos</h3>
                <p class="font-body text-body-md text-light-on-surface-variant">Área de juegos para que los más pequeños se diviertan durante el evento.</p>
              </div>
            </article>

            <article class="md:col-span-3 h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
              <img src="{{ $banosImage }}" alt="Baños de Rancho La Chula" class="w-full h-52 object-cover">
              <div class="p-5 flex flex-col gap-2 flex-1">
                <h3 class="font-title text-title-md text-light-on-surface">Baños</h3>
                <p class="font-body text-body-md text-light-on-surface-variant">Baños disponibles y cómodos para tus invitados durante todo el evento.</p>
              </div>
            </article>

            <article class="md:col-span-3 h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
              <img src="{{ $cocinaImage }}" alt="Cocina de Rancho La Chula" class="w-full h-52 object-cover">
              <div class="p-5 flex flex-col gap-2 flex-1">
                <h3 class="font-title text-title-md text-light-on-surface">Cocina</h3>
                <p class="font-body text-body-md text-light-on-surface-variant">Cocina equipada para calentar y preparar alimentos con facilidad.</p>
              </div>
            </article>

            <article class="md:col-span-3 h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
              <img src="{{ $canchaImage }}" alt="Cancha de Rancho La Chula" class="w-full h-52 object-cover">
              <div class="p-5 flex flex-col gap-2 flex-1">
                <h3 class="font-title text-title-md text-light-on-surface">Cancha</h3>
                <p class="font-body text-body-md text-light-on-surface-variant">Cancha para actividades y juegos al aire libre durante tu celebración.</p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- Qué incluye + Horarios -->
                  <!-- Qué incluye -->
      <section id="incluye" class="bg-light-surface border-t border-light-outline-variant py-14">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
          <div class="flex flex-col gap-3 mb-8">
            <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
              Qué incluye
            </h2>
            <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-on-surface-variant max-w-2xl text-pretty">
              Uso de las instalaciones del rancho para que disfrutes tu evento con comodidad.
            </p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 flex flex-col gap-4">
              <h3 class="font-title text-title-lg text-light-on-surface">Horarios</h3>
              <p class="font-body text-body-md text-light-on-surface-variant">
                Tu evento incluye 8 horas continuas de celebración más 3 horas previas para montaje y preparación.
              </p>
              <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex flex-col gap-4">
                <div class="flex items-center justify-between gap-4 border-b border-light-outline-variant pb-3">
                  <span class="font-title text-title-md text-light-on-surface">Preparación del evento</span>
                  <span class="font-mono text-mono-md text-light-primary tabular-nums">3 hrs previas</span>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-light-outline-variant pb-3">
                  <span class="font-title text-title-md text-light-on-surface">Duración del evento</span>
                  <span class="font-mono text-mono-md text-light-secondary tabular-nums">8 hrs continuas</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                  <span class="font-title text-title-md text-light-on-surface">Tiempo total en el salón</span>
                  <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">11 hrs</span>
                </div>
              </div>
            </div>

            <div class="lg:col-span-7 lg:border-l lg:border-light-outline-variant lg:pl-8 border-t lg:border-t-0 border-light-outline-variant pt-8 lg:pt-0">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-stretch">
                <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col gap-3">
                  <span class="w-10 h-10 rounded-full bg-light-surface-container text-light-primary inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">deck</span>
                  </span>
                  <h3 class="font-title text-title-md text-light-on-surface">Salón y palapa</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant">Uso de las instalaciones del salón y la palapa para tu evento.</p>
                </div>
                <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col gap-3">
                  <span class="w-10 h-10 rounded-full bg-light-surface-container text-light-primary inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">kitchen</span>
                  </span>
                  <h3 class="font-title text-title-md text-light-on-surface">Cocina equipada</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant">Cocina, enfriador, hielera y estufa para calentar alimentos.</p>
                </div>
                <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col gap-3">
                  <span class="w-10 h-10 rounded-full bg-light-surface-container text-light-primary inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">wc</span>
                  </span>
                  <h3 class="font-title text-title-md text-light-on-surface">Baños</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant">Baños disponibles para tus invitados durante todo el evento.</p>
                </div>
                <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col gap-3">
                  <span class="w-10 h-10 rounded-full bg-light-surface-container text-light-primary inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">local_parking</span>
                  </span>
                  <h3 class="font-title text-title-md text-light-on-surface">Estacionamiento</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant">Espacio de estacionamiento dentro del rancho para tus invitados.</p>
                </div>
                <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col gap-3 sm:col-span-2">
                  <span class="w-10 h-10 rounded-full bg-light-surface-container text-light-primary inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">sports_soccer</span>
                  </span>
                  <h3 class="font-title text-title-md text-light-on-surface">Jardín y áreas recreativas</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant">Jardín, cancha de fútbol y básquetbol para disfrutar al aire libre.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <div class="border-t-2 border-light-outline-variant"></div>

      <!-- Galería -->
      <section id="galeria" class="bg-light-surface-container-low py-14">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="flex flex-col gap-3 mb-8">
          <p class="font-label text-label-lg text-light-primary uppercase tracking-wider">Galería</p>
          <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
            Conoce el rancho
          </h2>
          <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-on-surface-variant max-w-2xl text-pretty">
            Un vistazo a nuestros espacios, eventos y momentos en Rancho La Chula.
          </p>
        </div>

        @php
          $galleryDir = public_path('Imagenes/Gallery');
          $galleryItems = [];
          if (is_dir($galleryDir)) {
            $files = collect(\Illuminate\Support\Facades\File::files($galleryDir))
              ->filter(fn($f) => preg_match('/\.(jpg|jpeg|png|webp|gif|mp4|mov)$/i', $f->getFilename()))
              ->sortBy(fn($f) => strtolower($f->getFilename()))
              ->values();
            $defaultCaptions = [
              'Imagenes/Gallery/Evento.jpeg' => 'Evento',
              'Imagenes/Gallery/Evento2.jpeg' => 'Montaje de evento',
              'Imagenes/Gallery/Juegos.jpeg' => 'Área de juegos',
              'Imagenes/Gallery/Cancha.jpeg' => 'Cancha',
              'Imagenes/Gallery/Palapa.jpeg' => 'Palapa',
              'Imagenes/Gallery/VideoEvento (1).mp4' => 'Video del evento',
              'Imagenes/Gallery/VideoEvento (2).mp4' => 'Ambiente en el rancho',
              'Imagenes/Gallery/1.jpeg' => 'Rancho La Chula',
            ];
            foreach ($files as $f) {
              $rel = 'Imagenes/Gallery/' . $f->getFilename();
              $isVideo = preg_match('/\.(mp4|mov)$/i', $f->getFilename()) === 1;
              $caption = $galleryCaptions[$rel] ?? ($defaultCaptions[$rel] ?? pathinfo($f->getFilename(), PATHINFO_FILENAME));
              $galleryItems[] = [
                'url' => '/Imagenes/Gallery/' . rawurlencode($f->getFilename()),
                'name' => $f->getFilename(),
                'is_video' => $isVideo,
                'caption' => $caption,
              ];
            }
          }
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
          @forelse ($galleryItems as $item)
            <figure class="{{ $item['is_video'] ? '' : 'group' }} rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
              @if ($item['is_video'])
                <video class="w-full h-64 object-cover bg-black" controls preload="metadata" playsinline>
                  <source src="{{ $item['url'] }}" type="video/mp4">
                  Tu navegador no soporta video.
                </video>
              @else
                <img src="{{ $item['url'] }}" alt="{{ $item['caption'] }}" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-[1.02]" loading="lazy">
              @endif
              <figcaption class="px-4 py-3 font-label text-label-sm text-light-on-surface-variant">{{ $item['caption'] }}</figcaption>
            </figure>
          @empty
            <p class="font-body text-body-md text-light-on-surface-variant">Pronto agregaremos fotos de la galería.</p>
          @endforelse
        </div>
      </section>
      <!-- Ubicación / Mapa -->
      <section id="ubicacion" class="bg-light-surface-container-low border-t border-light-outline-variant py-14">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
          <div class="lg:col-span-5 flex flex-col gap-5">
            <div class="inline-flex items-center gap-2 self-start rounded-full bg-light-surface-container-lowest border border-light-outline-variant px-4 py-1.5">
              <span class="material-symbols-outlined text-label-lg text-light-primary" aria-hidden="true">location_on</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant">Cómo llegar</span>
            </div>

            <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
              Ubicación de Rancho La Chula
            </h2>

            <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-on-surface-variant text-pretty">
              Consulta el mapa interactivo para trazar tu ruta y compartir la ubicación exacta con tus invitados y proveedores.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1">
              <a href="https://maps.app.goo.gl/uaYi69JD8omCigkg8" target="_blank" rel="noopener noreferrer" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-2 rounded-full bg-light-primary text-light-on-primary px-6 py-3 font-label text-label-lg shadow-sm transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">directions</span>
                <span data-design-text-token="label-lg">Abrir en Google Maps</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-7">
            <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest shadow-md">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3760.89385306464!2d-96.77547378939396!3d19.50320208171532!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85db351761fc0b37%3A0xd6ad0e0509891c3b!2sRancho%20La%20Chula!5e0!3m2!1ses-419!2smx!4v1797126963336!5m2!1ses-419!2smx" title="Ubicación de Rancho La Chula en Google Maps" class="w-full h-[380px] lg:h-[420px] border-0 block" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <footer class="bg-light-surface border-t border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-6 lg:px-12 py-4 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <img src="/Imagenes/logoRC.png" alt="Rancho La Chula" class="h-10 w-auto">
          <span class="font-label text-label-lg font-semibold text-light-on-surface">Rancho La Chula</span>
        </div>
        <div class="flex items-center gap-6">
          <a href="/disponibilidad" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Ver calendario</a>
          <a href="#espacios" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Espacios</a>
          <a href="#galeria" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Galería</a>
          <a href="#ubicacion" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Ubicación</a>
          <a href="https://www.facebook.com/profile.php?id=100071224131807&sk=photos" target="_blank" rel="noopener noreferrer" aria-label="Facebook de Rancho La Chula" class="inline-flex items-center gap-2 font-label text-[12px] leading-[16px] font-medium text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5" aria-hidden="true"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.52 1.49-3.92 3.78-3.92 1.1 0 2.24.2 2.24.2v2.47H15.2c-1.24 0-1.63.78-1.63 1.58v1.88h2.78l-.44 2.91h-2.34V20A10 10 0 0 0 22 12.06Z"/></svg>
            <span>Facebook</span>
          </a>
          <a href="https://wa.me/522281276797" target="_blank" rel="noopener noreferrer" class="font-label text-label-sm text-light-secondary hover:underline">WhatsApp directo</a>
        </div>
      </div>
      <div class="border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 py-3 text-center">
          <p class="font-label text-[12px] leading-[16px] text-light-on-surface-variant">© 2026 Rancho La Chula. Todos los derechos reservados.</p>
        </div>
      </div>
    </footer>
  </div>

  <!-- Hero Slideshow + Floating Card Script -->
  <script>
    (function () {
      var captions = [
        "Rancho La Chula",
        "Espacios para tu evento",
        "Momentos en Rancho La Chula"
      ];
      var trackEl = document.getElementById("hero-track");
      var dots = document.querySelectorAll(".slide-dot");
      var captionEl = document.getElementById("slide-caption");
      var totalRealSlides = captions.length;
      var currentSlide = 0;
      var isTransitioning = false;

      function updateDotsAndCaption(realIndex) {
        dots.forEach(function (dot, i) {
          if (i === realIndex) {
            dot.className = "slide-dot w-6 h-2 rounded-full bg-white transition-all duration-500";
          } else {
            dot.className = "slide-dot w-2 h-2 rounded-full bg-white/45 hover:bg-white/75 transition-all duration-500";
          }
        });
        if (captionEl) {
          captionEl.classList.add("opacity-0");
          setTimeout(function () {
            captionEl.textContent = captions[realIndex];
            captionEl.classList.remove("opacity-0");
          }, 300);
        }
      }

      function showSlide(targetIndex) {
        if (isTransitioning) return;

        // Handle backward wrap from 0 -> last slide smoothly
        if (targetIndex < 0) {
          isTransitioning = true;
          trackEl.style.transition = "none";
          trackEl.style.transform = "translateX(-" + (totalRealSlides * 100) + "%)";
          trackEl.offsetHeight; // force reflow
          trackEl.style.transition = "";
          currentSlide = totalRealSlides - 1;
          trackEl.style.transform = "translateX(-" + (currentSlide * 100) + "%)";
          updateDotsAndCaption(currentSlide);
          setTimeout(function () { isTransitioning = false; }, 1420);
          return;
        }

        // Handle forward slide (including seamless wrap from last -> clone 0)
        isTransitioning = true;
        currentSlide = targetIndex;
        trackEl.style.transform = "translateX(-" + (currentSlide * 100) + "%)";
        updateDotsAndCaption(currentSlide % totalRealSlides);

        setTimeout(function () {
          if (currentSlide === totalRealSlides) {
            trackEl.style.transition = "none";
            currentSlide = 0;
            trackEl.style.transform = "translateX(0%)";
            trackEl.offsetHeight; // force reflow
            trackEl.style.transition = "";
          }
          isTransitioning = false;
        }, 1420);
      }

      var timer = setInterval(function () {
        showSlide(currentSlide + 1);
      }, 5500);

      function resetTimer() {
        clearInterval(timer);
        timer = setInterval(function () {
          showSlide(currentSlide + 1);
        }, 5500);
      }

      document.getElementById("prev-slide-btn").addEventListener("click", function () {
        showSlide(currentSlide - 1);
        resetTimer();
      });

      document.getElementById("next-slide-btn").addEventListener("click", function () {
        showSlide(currentSlide + 1);
        resetTimer();
      });

      dots.forEach(function (dot) {
        dot.addEventListener("click", function () {
          showSlide(parseInt(dot.getAttribute("data-slide"), 10));
          resetTimer();
        });
      });

      // Hero date/guests -> disponibilidad
      var dateInput = document.getElementById("hero-date-input");
      var guestsSelect = document.getElementById("hero-guests-select");
      var ctaEl = document.getElementById("hero-whatsapp-cta");

      (function setMinDate(){
        var t = new Date();
        var yyyy = t.getFullYear();
        var mm = String(t.getMonth()+1).padStart(2,'0');
        var dd = String(t.getDate()).padStart(2,'0');
        var today = yyyy + '-' + mm + '-' + dd;
        dateInput.min = today;
        if (!dateInput.value || dateInput.value < today) dateInput.value = today;
      })();

      function updateHeroCard() {
        if (!dateInput.value) return;
        var params = "?fecha=" + dateInput.value + "&invitados=" + encodeURIComponent(guestsSelect.value);
        ctaEl.href = "/disponibilidad" + params;
      }

      dateInput.addEventListener("change", updateHeroCard);
      guestsSelect.addEventListener("change", updateHeroCard);
      updateHeroCard();
    })();
  </script>



  <script>
    (function(){
      var btn=document.getElementById('mobile-menu-btn');
      var menu=document.getElementById('mobile-menu');
      if(!btn||!menu) return;
      btn.addEventListener('click', function(){
        var open = menu.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      menu.querySelectorAll('a').forEach(function(a){ a.addEventListener('click', function(){ menu.classList.add('hidden'); btn.setAttribute('aria-expanded','false'); }); });
    })();
  </script>

  <script>
    (function(){
      // scrollSpy
      var links = Array.prototype.slice.call(document.querySelectorAll('[data-nav-link]'));
      var sections = links.map(function(a){ return document.querySelector(a.getAttribute('href')); }).filter(Boolean);
      function setActive(id){
        links.forEach(function(a){
          var on = a.getAttribute('href') === '#' + id;
          a.classList.toggle('text-light-primary', on);
          a.classList.toggle('border-light-primary', on);
          a.classList.toggle('text-light-on-surface-variant', !on);
          a.classList.toggle('border-transparent', !on);
        });
      }
      function onScroll(){
        var offset = 120;
        var current = sections[0] ? sections[0].id : 'inicio';
        sections.forEach(function(sec){
          var r = sec.getBoundingClientRect();
          if (r.top <= offset && r.bottom > offset) current = sec.id;
        });
        setActive(current);
      }
      window.addEventListener('scroll', onScroll, {passive:true});
      onScroll();
    })();
  </script>
</body></html>