<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Rancho La Chula')</title>
  <link rel="icon" type="image/png" href="/Imagenes/logoRC.png">
  <link rel="apple-touch-icon" href="/Imagenes/logoRC.png">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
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
          },
          borderRadius: {
            'sm': '6px',
            'DEFAULT': '12px',
            'md': '16px',
            'lg': '20px',
            'xl': '24px',
            'full': '9999px',
          },
          fontFamily: {
            'display': ['"Playfair Display"', 'Georgia', 'serif'],
            'headline': ['"Playfair Display"', 'Georgia', 'serif'],
            'title': ['"Poppins"', 'sans-serif'],
            'body': ['"Poppins"', 'sans-serif'],
            'label': ['"Poppins"', 'sans-serif'],
            'mono': ['"Spline Sans Mono"', 'ui-monospace', 'monospace'],
          },
          fontSize: {
            'display-lg': ['56px', { lineHeight: '1.04', letterSpacing: '-0.02em', fontWeight: '600' }],
            'display-lg-mobile': ['36px', { lineHeight: '1.08', letterSpacing: '-0.01em', fontWeight: '600' }],
            'headline-lg': ['36px', { lineHeight: '1.15', letterSpacing: '-0.01em', fontWeight: '600' }],
            'headline-lg-mobile': ['28px', { lineHeight: '1.2', letterSpacing: '-0.01em', fontWeight: '600' }],
            'headline-md': ['26px', { lineHeight: '1.2', letterSpacing: '-0.01em', fontWeight: '600' }],
            'title-lg': ['20px', { lineHeight: '1.35', letterSpacing: '0', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '1.45', letterSpacing: '0', fontWeight: '500' }],
            'body-lg': ['17px', { lineHeight: '1.7', letterSpacing: '0', fontWeight: '400' }],
            'body-md': ['15px', { lineHeight: '1.7', letterSpacing: '0', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '1.4', letterSpacing: '0', fontWeight: '500' }],
            'label-sm': ['12px', { lineHeight: '1.4', letterSpacing: '0.01em', fontWeight: '500' }],
            'mono-md': ['14px', { lineHeight: '1.4', letterSpacing: '0', fontWeight: '500' }],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&amp;family=Poppins:wght@400;500;600&amp;family=Spline+Sans+Mono:wght@400;500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <script>document.documentElement.classList.add('js');</script>
  <style>
    .material-symbols-outlined { display:inline-block;width:1em;height:1em;line-height:1;overflow:hidden;white-space:nowrap;vertical-align:middle;flex-shrink:0; }
    html { scroll-padding-top: 4.5rem; scroll-behavior: smooth; }

    .js .reveal { opacity: 0; transform: translateY(40px); transition: opacity .8s cubic-bezier(0.22, 1, 0.36, 1), transform .8s cubic-bezier(0.22, 1, 0.36, 1); }
    .js .reveal.is-visible { opacity: 1; transform: translateY(0); }
    .js .reveal-left { opacity: 0; transform: translateX(-28px); transition: opacity .75s cubic-bezier(0.22, 1, 0.36, 1), transform .75s cubic-bezier(0.22, 1, 0.36, 1); }
    .js .reveal-right { opacity: 0; transform: translateX(28px); transition: opacity .75s cubic-bezier(0.22, 1, 0.36, 1), transform .75s cubic-bezier(0.22, 1, 0.36, 1); }
    .js .reveal-left.is-visible, .js .reveal-right.is-visible { opacity: 1; transform: translateX(0); }
    .js .reveal-scale { opacity: 0; transform: scale(.96); transition: opacity .7s cubic-bezier(0.22, 1, 0.36, 1), transform .7s cubic-bezier(0.22, 1, 0.36, 1); }
    .js .reveal-scale.is-visible { opacity: 1; transform: scale(1); }
    .reveal-delay-1 { transition-delay: .1s; }
    .reveal-delay-2 { transition-delay: .2s; }
    .reveal-delay-3 { transition-delay: .3s; }
    .reveal-delay-4 { transition-delay: .4s; }

    .js .stagger > * { opacity: 0; transform: translateY(18px); transition: opacity .6s ease, transform .6s cubic-bezier(0.22, 1, 0.36, 1); }
    .js .stagger.is-visible > * { opacity: 1; transform: translateY(0); }
    .js .stagger.is-visible > *:nth-child(1) { transition-delay: .05s; }
    .js .stagger.is-visible > *:nth-child(2) { transition-delay: .12s; }
    .js .stagger.is-visible > *:nth-child(3) { transition-delay: .19s; }
    .js .stagger.is-visible > *:nth-child(4) { transition-delay: .26s; }
    .js .stagger.is-visible > *:nth-child(5) { transition-delay: .33s; }
    .js .stagger.is-visible > *:nth-child(6) { transition-delay: .40s; }

    .img-zoom { overflow: hidden; }
    .img-zoom img, .img-zoom video { transition: transform .6s cubic-bezier(0.22, 1, 0.36, 1); transform: scale(1); }
    .img-zoom:hover img, .img-zoom:hover video { transform: scale(1.04); }

    .lift-card { transition: transform .28s ease, box-shadow .28s ease; }
    .lift-card:hover { transform: translateY(-4px); box-shadow: 0 14px 32px rgba(35,25,23,0.10); }

    .btn-anim { transition: transform .18s ease, box-shadow .18s ease, background-color .18s ease, color .18s ease, border-color .18s ease; }
    .btn-anim:hover { transform: translateY(-2px); }
    .btn-anim:active { transform: translateY(0); }

    .nav-link-anim { position: relative; }
    .nav-link-anim::after { content:''; position:absolute; left:0; bottom:-4px; width:100%; height:2px; background:#882D15; transform:scaleX(0); transform-origin:left; transition:transform .25s ease; }
    .nav-link-anim:hover::after { transform:scaleX(1); }

    .soft-float { animation: softFloat 6s ease-in-out infinite; }
    @keyframes softFloat { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }

    .hero-animate > * { opacity: 0; transform: translateY(24px); animation: heroIn .9s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
    .hero-animate > *:nth-child(1) { animation-delay: .1s; }
    .hero-animate > *:nth-child(2) { animation-delay: .28s; }
    .hero-animate > *:nth-child(3) { animation-delay: .46s; }
    .hero-animate > *:nth-child(4) { animation-delay: .64s; }
    @keyframes heroIn { to { opacity: 1; transform: translateY(0); } }

    /* text reveal */
    .js .text-animate { visibility: visible; }
    .js .text-animate .word { display: inline-block; opacity: 0; transform: translateY(1.15em) rotate(2deg); transform-origin: bottom left; transition: opacity .55s ease, transform .7s cubic-bezier(0.22, 1, 0.36, 1); }
    .js .text-animate.is-visible .word { opacity: 1; transform: translateY(0) rotate(0); }

    @media (prefers-reduced-motion: reduce) {
      .js .reveal, .js .reveal-left, .js .reveal-right, .js .reveal-scale, .js .stagger > * { opacity: 1; transform: none; transition: none; }
      .img-zoom img, .img-zoom video { transition: none; }
      .lift-card, .btn-anim { transition: none; }
      .hero-animate > * { opacity: 1; transform: none; animation: none; }
      .js .text-animate .word { opacity: 1; transform: none; transition: none; }
      .soft-float { animation: none; }
    }
    @stack('styles')
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col">
    @php
      $active = $activePage ?? '';
      $prefix = $navPrefix ?? '/';
      $isHome = $active === 'inicio';
      $linkBase = 'font-label text-[13px] leading-none transition-colors duration-150 pb-0.5 border-b-2';
      $linkOn = 'text-light-primary border-light-primary';
      $linkOff = 'text-light-on-surface-variant border-transparent hover:text-light-primary';
      $mobileBase = 'font-label text-label-lg transition-colors duration-150';
      $mobileOn = 'text-light-primary';
      $mobileOff = 'text-light-on-surface-variant hover:text-light-primary';
    @endphp
    <header class="sticky top-0 z-30 bg-light-surface/95 backdrop-blur-sm border-b border-light-outline-variant/70">
      <div class="max-w-7xl mx-auto px-6 lg:px-12 h-16 flex items-center justify-between gap-4">
        <a href="/" class="inline-flex items-center gap-3 shrink-0">
          <img src="/Imagenes/logoRC.png" alt="Rancho La Chula" class="h-10 md:h-11 w-auto">
          <span class="font-display text-[20px] leading-none text-light-on-surface">Rancho La Chula</span>
        </a>

        <nav aria-label="Navegación principal" class="hidden md:flex items-center gap-6" id="main-nav">
          <a href="{{ $isHome ? '#inicio' : '/' }}" @if($isHome) data-nav-link @endif class="nav-link nav-link-anim {{ $linkBase }} {{ $active === 'inicio' ? $linkOn : $linkOff }}">Inicio</a>
          <a href="{{ $isHome ? '#espacios' : '/#espacios' }}" @if($isHome) data-nav-link @endif class="nav-link nav-link-anim {{ $linkBase }} {{ $linkOff }}">Espacios</a>
          <a href="{{ $isHome ? '#incluye' : '/#incluye' }}" @if($isHome) data-nav-link @endif class="nav-link nav-link-anim {{ $linkBase }} {{ $linkOff }}">Qué incluye</a>
          <a href="{{ $isHome ? '#galeria' : '/#galeria' }}" @if($isHome) data-nav-link @endif class="nav-link nav-link-anim {{ $linkBase }} {{ $linkOff }}">Galería</a>
          <a href="{{ $isHome ? '#ubicacion' : '/#ubicacion' }}" @if($isHome) data-nav-link @endif class="nav-link nav-link-anim {{ $linkBase }} {{ $linkOff }}">Ubicación</a>
          <a href="/disponibilidad" @if($active === 'disponibilidad') aria-current="page" @endif class="nav-link-anim {{ $linkBase }} {{ $active === 'disponibilidad' ? $linkOn : $linkOff }}">Disponibilidad</a>
        </nav>

        <div class="flex items-center gap-3">
          <a href="https://wa.me/522281276797?text=Hola%2C%20me%20interesa%20cotizar%20un%20evento%20en%20Rancho%20La%20Chula." target="_blank" rel="noopener noreferrer" class="btn-anim hidden sm:inline-flex items-center justify-center gap-2 rounded-full bg-light-secondary text-light-on-secondary px-4 py-2 font-label text-[13px] leading-none hover:bg-[#245744]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chat</span>
            <span>WhatsApp</span>
          </a>
          <button id="mobile-menu-btn" type="button" aria-label="Abrir menú" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
          </button>
        </div>
      </div>
      <div id="mobile-menu" class="hidden md:hidden border-t border-light-outline-variant bg-light-surface-container-lowest">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex flex-col gap-3" aria-label="Navegación móvil">
          <a href="{{ $isHome ? '#inicio' : '/' }}" class="{{ $mobileBase }} {{ $active === 'inicio' ? $mobileOn : $mobileOff }}">Inicio</a>
          <a href="{{ $isHome ? '#espacios' : '/#espacios' }}" class="{{ $mobileBase }} {{ $mobileOff }}">Espacios</a>
          <a href="{{ $isHome ? '#incluye' : '/#incluye' }}" class="{{ $mobileBase }} {{ $mobileOff }}">Qué incluye</a>
          <a href="{{ $isHome ? '#galeria' : '/#galeria' }}" class="{{ $mobileBase }} {{ $mobileOff }}">Galería</a>
          <a href="{{ $isHome ? '#ubicacion' : '/#ubicacion' }}" class="{{ $mobileBase }} {{ $mobileOff }}">Ubicación</a>
          <a href="/disponibilidad" class="{{ $mobileBase }} {{ $active === 'disponibilidad' ? $mobileOn : $mobileOff }}">Disponibilidad</a>
          <a href="https://wa.me/522281276797?text=Hola%2C%20me%20interesa%20cotizar%20un%20evento%20en%20Rancho%20La%20Chula." target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-full bg-light-secondary text-light-on-secondary px-5 py-2.5 font-label text-label-lg mt-2">WhatsApp</a>
        </nav>
      </div>
    </header>

    <main class="flex-1">
      @yield('content')
    </main>

    <footer class="bg-light-surface-container-low border-t border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-6 lg:px-12 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
          <a href="/" class="inline-flex items-center gap-2.5 shrink-0">
            <img src="/Imagenes/logoRC.png" alt="Rancho La Chula" class="h-9 w-auto">
            <span class="font-display text-[18px] leading-none text-light-on-surface">Rancho La Chula</span>
          </a>
          <span class="hidden md:inline text-light-outline-variant">|</span>
          <p class="font-label text-label-sm text-light-on-surface-variant">Salón campestre en Emiliano Zapata, Veracruz</p>
        </div>
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
          <a href="/disponibilidad" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">Disponibilidad</a>
          <a href="/#espacios" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">Espacios</a>
          <a href="/#galeria" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">Galería</a>
          <a href="/#ubicacion" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">Ubicación</a>
          <a href="https://www.facebook.com/profile.php?id=100071224131807&sk=photos" target="_blank" rel="noopener noreferrer" aria-label="Facebook de Rancho La Chula" class="inline-flex items-center gap-1.5 font-label text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4" aria-hidden="true"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.52 1.49-3.92 3.78-3.92 1.1 0 2.24.2 2.24.2v2.47H15.2c-1.24 0-1.63.78-1.63 1.58v1.88h2.78l-.44 2.91h-2.34V20A10 10 0 0 0 22 12.06Z"/></svg>
            <span>Facebook</span>
          </a>
          <a href="https://wa.me/522281276797" target="_blank" rel="noopener noreferrer" class="font-label text-label-sm text-light-secondary hover:underline">WhatsApp</a>
        </div>
      </div>
      <div class="border-t border-light-outline-variant/70">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 py-2.5">
          <p class="font-label text-[12px] leading-[16px] text-light-on-surface-variant">© 2026 Rancho La Chula. Todos los derechos reservados.</p>
        </div>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      /* reveal observer */
      var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      function splitWords(el) {
        if (el.dataset.splitDone) return;
        var text = el.textContent;
        if (!text || !text.trim()) return;
        var parts = text.split(/(\s+)/);
        el.textContent = '';
        var delay = 0;
        parts.forEach(function (part) {
          if (!part) return;
          if (/^\s+$/.test(part)) { el.appendChild(document.createTextNode(part)); return; }
          var span = document.createElement('span');
          span.className = 'word';
          span.style.transitionDelay = (delay * 0.045) + 's';
          span.textContent = part;
          el.appendChild(span);
          delay++;
        });
        el.dataset.splitDone = '1';
      }

      var textItems = document.querySelectorAll('.text-animate');
      if (!reduce) {
        textItems.forEach(splitWords);
      }

      var items = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale, .text-animate, .stagger');
      if (!items.length) return;
      if (reduce || !('IntersectionObserver' in window)) {
        items.forEach(function (el) { el.classList.add('is-visible'); });
        return;
      }
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
      items.forEach(function (el) { io.observe(el); });
    })();
  </script>
  @stack('scripts')
</body>
</html>
