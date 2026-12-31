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

@extends('layouts.public', ['activePage' => 'inicio'])

@section('title', 'Rancho La Chula — Salón campestre en Emiliano Zapata, Veracruz')

@push('styles')
  .hero-track {
    transition: transform 1.4s cubic-bezier(0.22, 1, 0.36, 1);
    will-change: transform;
  }
@endpush

@section('content')
      <!-- Hero -->
      <section id="inicio" class="relative min-h-[calc(100svh-4rem)] flex items-center overflow-hidden bg-[#1f1815]">
        <div id="hero-slides" class="absolute inset-0 overflow-hidden">
          <div id="hero-track" class="hero-track flex h-full w-full" style="transform: translateX(0%);">
            <img src="/Imagenes/Hero/2.jpeg" alt="Jardín y palapa de Rancho La Chula" class="w-full h-full flex-shrink-0 object-cover">
            <img src="/Imagenes/Hero/3.jpeg" alt="Espacio para eventos en Rancho La Chula" class="w-full h-full flex-shrink-0 object-cover">
            <img src="/Imagenes/Hero/4.jpeg" alt="Área verde de Rancho La Chula" class="w-full h-full flex-shrink-0 object-cover">
            <img src="/Imagenes/Hero/2.jpeg" alt="" aria-hidden="true" class="w-full h-full flex-shrink-0 object-cover">
          </div>
        </div>

        <div class="absolute inset-0 bg-gradient-to-r from-[#1a1412]/80 via-[#1a1412]/45 to-[#1a1412]/10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#1a1412]/55 via-transparent to-[#1a1412]/10"></div>

        <div class="relative z-10 max-w-7xl mx-auto w-full px-6 lg:px-12 py-8 lg:py-10">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-end">
            <div class="lg:col-span-7 flex flex-col gap-6 text-white">
              <p class="font-label text-label-sm tracking-[0.08em] uppercase text-white/75">Emiliano Zapata, Veracruz</p>

              <div class="flex flex-col gap-3 max-w-2xl">
                <h1 class="text-animate font-display text-[40px] leading-[1.06] md:text-[56px] text-white text-balance">Rancho La Chula</h1>
                <p class="font-body text-[16px] leading-[28px] md:text-[18px] md:leading-[30px] text-white/88 max-w-xl text-pretty">
                  Jardín, palapa y espacios abiertos para bodas, XV años y reuniones familiares. Un lugar amplio, fácil de montar y cómodo para tus invitados.
                </p>
              </div>


              <div class="flex flex-wrap items-center gap-4 pt-2">
                <div class="inline-flex items-center gap-2 rounded-full bg-black/25 border border-white/20 backdrop-blur-sm px-3 py-2">
                  <button id="prev-slide-btn" type="button" aria-label="Foto anterior" class="w-8 h-8 rounded-full inline-flex items-center justify-center text-white hover:bg-white/10 transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                  </button>
                  <div class="flex items-center gap-1.5 px-1" id="slide-dots">
                    <button type="button" data-slide="0" aria-label="Ver foto 1" class="slide-dot w-6 h-2 rounded-full bg-white transition-all duration-500"></button>
                    <button type="button" data-slide="1" aria-label="Ver foto 2" class="slide-dot w-2 h-2 rounded-full bg-white/45 hover:bg-white/75 transition-all duration-500"></button>
                    <button type="button" data-slide="2" aria-label="Ver foto 3" class="slide-dot w-2 h-2 rounded-full bg-white/45 hover:bg-white/75 transition-all duration-500"></button>
                  </div>
                  <button id="next-slide-btn" type="button" aria-label="Siguiente foto" class="w-8 h-8 rounded-full inline-flex items-center justify-center text-white hover:bg-white/10 transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                  </button>
                </div>
                <span id="slide-caption" class="font-label text-label-sm text-white/75 transition-opacity duration-700">Jardín principal, andador de piedra y palapa</span>
              </div>
            </div>

            <div class="lg:col-span-5 flex lg:justify-end">
              <div class="w-full max-w-md rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant/80 shadow-[0_20px_48px_rgba(35,25,23,0.18)] overflow-hidden">
                <div class="p-5 lg:p-6 flex flex-col gap-4">
                  <div class="flex flex-col gap-1">
                    <p class="font-label text-label-sm text-light-on-surface-variant">Cotización</p>
                    <h2 class="font-headline text-[24px] leading-[1.2] text-light-on-surface">Revisa tu fecha</h2>
                    <p class="font-body text-[14px] leading-[22px] text-light-on-surface-variant">Elige la fecha y el número de invitados para continuar.</p>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="hero-date-input" class="font-label text-label-sm text-light-on-surface">Fecha del evento</label>
                    <input id="hero-date-input" type="date" value="2026-12-19" min="" class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-4 py-3 font-mono text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-light-primary">
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="hero-guests-select" class="font-label text-label-sm text-light-on-surface">Número de invitados</label>
                    <select id="hero-guests-select" class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-4 py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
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

                  <div class="flex items-center justify-between gap-4 pt-1 text-body-md">
                    <span class="text-light-on-surface-variant">Tiempo incluido</span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums">8 hrs + 3 hrs de montaje</span>
                  </div>

                  <a id="hero-whatsapp-cta" href="/disponibilidad" class="mt-1 w-full inline-flex items-center justify-center gap-2 rounded-full bg-light-primary text-light-on-primary px-6 py-3.5 font-label text-label-lg transition-colors duration-150 hover:bg-light-primary-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
                    <span id="hero-cta-label">Ver fechas disponibles</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Espacios -->
      <section id="espacios" class="bg-light-surface py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-end mb-10 lg:mb-14">
            <div class="lg:col-span-7 flex flex-col gap-4">
              <p class="font-label text-label-sm tracking-[0.08em] uppercase text-light-primary">Espacios</p>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance max-w-2xl">
                Jardín y palapa para recibir a tus invitados con calma
              </h2>
              <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-2xl">
                El rancho combina áreas verdes abiertas con una palapa techada. Puedes montar ceremonia, comida y pista de baile en un mismo lugar.
              </p>
            </div>
            <div class="lg:col-span-5 lg:flex lg:justify-end">
              <a href="/disponibilidad" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-light-primary-container transition-colors duration-150">
                <span>Consultar disponibilidad</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <article class="md:col-span-7 rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant/70 overflow-hidden">
              <img src="{{ $palapaImage }}" alt="Palapa techada de Rancho La Chula" class="w-full h-72 lg:h-[380px] object-cover">
              <div class="p-6 lg:p-8 flex flex-col gap-4">
                <div class="flex flex-col gap-1">
                  <h3 class="font-headline text-[28px] leading-[1.2] text-light-on-surface">Palapa</h3>
                </div>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-xl">
                  Espacio techado con piso firme, iluminación y vista al jardín. Funciona bien para banquete, mesa principal y pista de baile.
                </p>
              </div>
            </article>

            <article class="md:col-span-5 rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant/70 overflow-hidden">
              <img src="{{ $jardinImage }}" alt="Jardín de Rancho La Chula" class="w-full h-72 lg:h-[380px] object-cover">
              <div class="p-6 lg:p-8 flex flex-col gap-4">
                <div class="flex flex-col gap-1">
                  <h3 class="font-headline text-[28px] leading-[1.2] text-light-on-surface">Jardín</h3>
                </div>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-xl">
                  Área verde amplia para ceremonia civil, coctel, inflables o carpa adicional, conectada por andador de piedra.
                </p>
              </div>
            </article>
          </div>

          <div class="mt-10 pt-10 border-t border-light-outline-variant/70">
            <div class="flex flex-col gap-2 mb-6">
              <p class="font-title text-title-md text-light-on-surface">También en el rancho</p>
              <p class="font-body text-body-md text-light-on-surface-variant">Espacios de apoyo para que el evento se sienta completo.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
              <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 overflow-hidden">
                <img src="{{ $juegosImage }}" alt="Zona de juegos de Rancho La Chula" class="w-full h-44 object-cover">
                <div class="p-4 flex flex-col gap-1.5">
                  <h3 class="font-title text-title-md text-light-on-surface">Zona de juegos</h3>
                  <p class="font-body text-[14px] leading-[22px] text-light-on-surface-variant">Un espacio para que niñas y niños se diviertan durante la reunión.</p>
                </div>
              </article>

              <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 overflow-hidden">
                <img src="{{ $banosImage }}" alt="Baños de Rancho La Chula" class="w-full h-44 object-cover">
                <div class="p-4 flex flex-col gap-1.5">
                  <h3 class="font-title text-title-md text-light-on-surface">Baños</h3>
                  <p class="font-body text-[14px] leading-[22px] text-light-on-surface-variant">Baños disponibles para tus invitados durante todo el evento.</p>
                </div>
              </article>

              <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 overflow-hidden">
                <img src="{{ $cocinaImage }}" alt="Cocina de Rancho La Chula" class="w-full h-44 object-cover">
                <div class="p-4 flex flex-col gap-1.5">
                  <h3 class="font-title text-title-md text-light-on-surface">Cocina</h3>
                  <p class="font-body text-[14px] leading-[22px] text-light-on-surface-variant">Cocina equipada para calentar y organizar alimentos con facilidad.</p>
                </div>
              </article>

              <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 overflow-hidden">
                <img src="{{ $canchaImage }}" alt="Cancha de Rancho La Chula" class="w-full h-44 object-cover">
                <div class="p-4 flex flex-col gap-1.5">
                  <h3 class="font-title text-title-md text-light-on-surface">Cancha</h3>
                  <p class="font-body text-[14px] leading-[22px] text-light-on-surface-variant">Cancha de fútbol y básquetbol para actividades al aire libre.</p>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>

      <!-- Qué incluye -->
      <section id="incluye" class="bg-light-surface-container-low border-y border-light-outline-variant/70 py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
          <div class="max-w-2xl flex flex-col gap-4 mb-10 lg:mb-14">
            <p class="font-label text-label-sm tracking-[0.08em] uppercase text-light-primary">Qué incluye</p>
            <h2 class="text-animate font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">El lugar listo para tu evento</h2>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
              La renta incluye el uso de las instalaciones del rancho y tiempo suficiente para montar con calma antes de recibir a tus invitados.
            </p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <div class="lg:col-span-5 flex flex-col gap-5 reveal">
              <h3 class="font-title text-title-lg text-light-on-surface">Horarios</h3>
              <div class="reveal-scale rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant/70 overflow-hidden">
                <div class="flex items-baseline justify-between gap-4 px-6 py-4 border-b border-light-outline-variant/60">
                  <span class="font-body text-body-md text-light-on-surface">Montaje</span>
                  <span class="font-mono text-mono-md text-light-on-surface tabular-nums">3 horas previas</span>
                </div>
                <div class="flex items-baseline justify-between gap-4 px-6 py-4 border-b border-light-outline-variant/60">
                  <span class="font-body text-body-md text-light-on-surface">Evento</span>
                  <span class="font-mono text-mono-md text-light-on-surface tabular-nums">8 horas</span>
                </div>
                <div class="flex items-baseline justify-between gap-4 px-6 py-4">
                  <span class="font-body text-body-md text-light-on-surface">Tiempo total</span>
                  <span class="font-mono text-mono-md text-light-primary tabular-nums">11 horas</span>
                </div>
              </div>
              <p class="font-body text-body-md text-light-on-surface-variant">
                Si necesitas más tiempo, se puede cotizar por separado.
              </p>
            </div>

            <div class="lg:col-span-7">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                <div class="flex gap-4">
                  <span class="w-10 h-10 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/60 text-light-primary inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">deck</span>
                  </span>
                  <div class="flex flex-col gap-1">
                    <h3 class="font-title text-title-md text-light-on-surface">Palapa y salón</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">Uso de la palapa y áreas del salón para tu montaje y celebración.</p>
                  </div>
                </div>
                <div class="flex gap-4">
                  <span class="w-10 h-10 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/60 text-light-primary inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">kitchen</span>
                  </span>
                  <div class="flex flex-col gap-1">
                    <h3 class="font-title text-title-md text-light-on-surface">Cocina equipada</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">Cocina, enfriador, hielera y estufa para calentar alimentos.</p>
                  </div>
                </div>
                <div class="flex gap-4">
                  <span class="w-10 h-10 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/60 text-light-primary inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">wc</span>
                  </span>
                  <div class="flex flex-col gap-1">
                    <h3 class="font-title text-title-md text-light-on-surface">Baños</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">Baños disponibles para invitados durante el evento.</p>
                  </div>
                </div>
                <div class="flex gap-4">
                  <span class="w-10 h-10 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/60 text-light-primary inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_parking</span>
                  </span>
                  <div class="flex flex-col gap-1">
                    <h3 class="font-title text-title-md text-light-on-surface">Estacionamiento</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">Espacio para estacionar dentro del rancho.</p>
                  </div>
                </div>
                <div class="flex gap-4 sm:col-span-2">
                  <span class="w-10 h-10 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/60 text-light-primary inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">sports_soccer</span>
                  </span>
                  <div class="flex flex-col gap-1">
                    <h3 class="font-title text-title-md text-light-on-surface">Jardín y áreas recreativas</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">Jardín, cancha de fútbol y básquetbol para disfrutar al aire libre.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Galería -->
      <section id="galeria" class="bg-light-surface py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 lg:mb-14">
            <div class="max-w-2xl flex flex-col gap-4">
              <p class="font-label text-label-sm tracking-[0.08em] uppercase text-light-primary">Galería</p>
              <h2 class="text-animate font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Así se ve el rancho</h2>
              <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                Fotos y videos de eventos, montajes y espacios en Rancho La Chula.
              </p>
            </div>
            <a href="https://www.facebook.com/profile.php?id=100071224131807&sk=photos" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-150 shrink-0">
              <span>Ver más en Facebook</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_outward</span>
            </a>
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
                'Imagenes/Gallery/Juegos.jpeg' => 'Zona de juegos',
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
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($galleryItems as $item)
              <figure class="reveal lift-card rounded-xl overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant/60">
                @if ($item['is_video'])
                  <div class="img-zoom">
                    <video class="w-full h-72 object-cover bg-[#1f1815]" controls preload="metadata" playsinline>
                      <source src="{{ $item['url'] }}" type="video/mp4">
                      Tu navegador no soporta video.
                    </video>
                  </div>
                @else
                  <div class="img-zoom">
                    <img src="{{ $item['url'] }}" alt="{{ $item['caption'] }}" class="w-full h-72 object-cover" loading="lazy">
                  </div>
                @endif
                <figcaption class="px-4 py-3 font-body text-[14px] leading-[20px] text-light-on-surface-variant">{{ $item['caption'] }}</figcaption>
              </figure>
            @empty
              <p class="font-body text-body-md text-light-on-surface-variant">Pronto agregaremos fotos de la galería.</p>
            @endforelse
          </div>
        </div>
      </section>

      <!-- Ubicación -->
      <section id="ubicacion" class="bg-light-surface-container-low border-t border-light-outline-variant/70 py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
          <div class="lg:col-span-4 flex flex-col gap-5">
            <p class="font-label text-label-sm tracking-[0.08em] uppercase text-light-primary">Ubicación</p>
            <h2 class="text-animate font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">En Emiliano Zapata, Veracruz</h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
              Comparte la ubicación con tus invitados o abre el mapa para trazar la ruta desde tu punto de partida.
            </p>
            <a href="https://maps.app.goo.gl/uaYi69JD8omCigkg8" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 self-start font-label text-label-lg text-light-primary hover:text-light-primary-container transition-colors duration-150">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">directions</span>
              <span>Abrir en Google Maps</span>
            </a>
          </div>

          <div class="lg:col-span-8">
            <div class="rounded-2xl overflow-hidden border border-light-outline-variant/70 bg-light-surface-container-lowest">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3760.89385306464!2d-96.77547378939396!3d19.50320208171532!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85db351761fc0b37%3A0xd6ad0e0509891c3b!2sRancho%20La%20Chula!5e0!3m2!1ses-419!2smx!4v1797126963336!5m2!1ses-419!2smx" title="Ubicación de Rancho La Chula en Google Maps" class="w-full h-[380px] lg:h-[460px] border-0 block" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
          </div>
        </div>
      </section>
@endsection

@push('scripts')
  <script>
    (function () {
      var menuBtn = document.getElementById('mobile-menu-btn');
      var menu = document.getElementById('mobile-menu');
      if (menuBtn && menu) {
        menuBtn.addEventListener('click', function () {
          var open = !menu.classList.contains('hidden');
          menu.classList.toggle('hidden');
          menuBtn.setAttribute('aria-expanded', String(!open));
        });
        menu.querySelectorAll('a').forEach(function (a) {
          a.addEventListener('click', function () {
            menu.classList.add('hidden');
            menuBtn.setAttribute('aria-expanded', 'false');
          });
        });
      }

      var captions = [
        "Jardín principal, andador de piedra y palapa",
        "Espacios abiertos para montar tu evento",
        "Un lugar verde para celebrar en familia"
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
        if (targetIndex < 0) {
          isTransitioning = true;
          trackEl.style.transition = "none";
          trackEl.style.transform = "translateX(-" + (totalRealSlides * 100) + "%)";
          trackEl.offsetHeight;
          trackEl.style.transition = "";
          currentSlide = totalRealSlides - 1;
          trackEl.style.transform = "translateX(-" + (currentSlide * 100) + "%)";
          updateDotsAndCaption(currentSlide);
          setTimeout(function () { isTransitioning = false; }, 1420);
          return;
        }
        isTransitioning = true;
        currentSlide = targetIndex;
        trackEl.style.transform = "translateX(-" + (currentSlide * 100) + "%)";
        updateDotsAndCaption(currentSlide % totalRealSlides);
        setTimeout(function () {
          if (currentSlide === totalRealSlides) {
            trackEl.style.transition = "none";
            currentSlide = 0;
            trackEl.style.transform = "translateX(0%)";
            trackEl.offsetHeight;
            trackEl.style.transition = "";
          }
          isTransitioning = false;
        }, 1420);
      }

      var timer = setInterval(function () { showSlide(currentSlide + 1); }, 5500);
      function resetTimer() {
        clearInterval(timer);
        timer = setInterval(function () { showSlide(currentSlide + 1); }, 5500);
      }
      document.getElementById("prev-slide-btn").addEventListener("click", function () { showSlide(currentSlide - 1); resetTimer(); });
      document.getElementById("next-slide-btn").addEventListener("click", function () { showSlide(currentSlide + 1); resetTimer(); });
      dots.forEach(function (dot) {
        dot.addEventListener("click", function () {
          showSlide(parseInt(dot.getAttribute("data-slide"), 10));
          resetTimer();
        });
      });

      var dateInput = document.getElementById("hero-date-input");
      var guestsSelect = document.getElementById("hero-guests-select");
      var cta = document.getElementById("hero-whatsapp-cta");

      function pad2(n) { return String(n).padStart(2, "0"); }
      function toISODate(date) { return date.getFullYear() + "-" + pad2(date.getMonth() + 1) + "-" + pad2(date.getDate()); }
      var today = new Date();
      var todayISO = toISODate(today);

      if (dateInput) {
        dateInput.min = todayISO;
        if (!dateInput.value || dateInput.value < todayISO) {
          dateInput.value = todayISO;
        }
        dateInput.addEventListener("change", function () {
          if (dateInput.value && dateInput.value < todayISO) {
            dateInput.value = todayISO;
          }
        });
      }

      function updateQuoteCta() {
        if (!cta) return;
        var fecha = dateInput ? dateInput.value : "";
        var invitados = guestsSelect ? guestsSelect.value : "";
        var params = new URLSearchParams();
        if (fecha) params.set("fecha", fecha);
        if (invitados) params.set("invitados", invitados);
        cta.href = "/disponibilidad" + (params.toString() ? "?" + params.toString() : "");
      }

      if (dateInput) dateInput.addEventListener("change", updateQuoteCta);
      if (guestsSelect) guestsSelect.addEventListener("change", updateQuoteCta);
      updateQuoteCta();

      var navLinks = Array.prototype.slice.call(document.querySelectorAll("[data-nav-link]"));
      var sections = navLinks.map(function (link) {
        var href = link.getAttribute("href") || "";
        if (href.charAt(0) !== "#") return null;
        return document.querySelector(href);
      }).filter(Boolean);

      function setActiveLink(id) {
        navLinks.forEach(function (link) {
          var href = link.getAttribute("href");
          var isActive = href === "#" + id;
          link.classList.toggle("text-light-primary", isActive);
          link.classList.toggle("border-light-primary", isActive);
          link.classList.toggle("text-light-on-surface-variant", !isActive);
          link.classList.toggle("border-transparent", !isActive);
        });
      }

      function updateActiveLink() {
        if (!sections.length) return;
        var offset = 120;
        var currentId = sections[0].id;
        sections.forEach(function (section) {
          var rect = section.getBoundingClientRect();
          if (rect.top <= offset && rect.bottom > offset) currentId = section.id;
        });
        if ((window.innerHeight + window.scrollY) >= (document.body.offsetHeight - 8)) {
          currentId = sections[sections.length - 1].id;
        }
        setActiveLink(currentId);
      }

      window.addEventListener("scroll", updateActiveLink, { passive: true });
      window.addEventListener("resize", updateActiveLink);
      window.addEventListener("load", updateActiveLink);
      updateActiveLink();
    })();
  </script>
@endpush
