<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Imágenes del sitio · Admin Rancho La Chula</title>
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
      'light-error': '#BA1A1A','light-error-container': '#FFDAD6','light-on-error-container': '#93000A',
      'light-surface': '#FFF8F6','light-surface-container-lowest': '#FFFFFF','light-surface-container-low': '#FFF1ED','light-surface-container': '#FEE9E5','light-surface-container-high': '#F8E4DF','light-surface-container-highest': '#F2DED9',
      'light-on-surface': '#231917','light-on-surface-variant': '#56423D','light-outline': '#8A726C','light-outline-variant': '#DDC0B9',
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
  <style>
    .material-symbols-outlined{display:inline-block;line-height:1!important;vertical-align:middle;}
    [hidden]{display:none!important;}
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
          <a href="/admin" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">Resumen y agenda</a>
          <a href="/admin/imagenes" class="font-label text-label-lg text-light-primary border-b-2 border-light-primary pb-0.5">Sitio web</a>
          <a href="/admin#seguridad" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-150">Seguridad</a>
        </nav>
        <div class="flex items-center gap-3">
          <a href="/" target="_blank" class="hidden sm:inline-flex items-center gap-2 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-2.5 font-label text-label-lg hover:bg-light-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span><span>Ver sitio</span>
          </a>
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
        <h1 class="font-display text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Imágenes del sitio web</h1>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Sube fotos, elige dónde se muestran y actualiza las portadas de cada espacio.</p>
      </div>

      <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-stretch" aria-label="Resumen de imágenes">
        <a href="#seccion-hero" class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4 hover:border-light-primary/40 transition-colors duration-150">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Carrusel de inicio</span>
            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ count($heroImages) }}</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-surface-container text-light-primary inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">view_carousel</span></span>
        </a>
        <a href="#seccion-galeria" class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4 hover:border-light-primary/40 transition-colors duration-150">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Galería</span>
            <span class="font-headline text-headline-lg text-light-secondary tabular-nums">{{ count($galleryImages) }}</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">photo_library</span></span>
        </a>
        <a href="#seccion-otras" class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4 hover:border-light-primary/40 transition-colors duration-150">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Otras imágenes</span>
            <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ count($otherImages) }}</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-surface-container-low text-light-on-surface-variant inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">folder_open</span></span>
        </a>
      </section>

      <section class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-md flex flex-col gap-5">
        <header class="flex flex-col gap-1 border-b border-light-outline-variant pb-4">
          <h2 class="font-headline text-headline-md text-light-on-surface">Subir imágenes</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Arrastra tus archivos o selecciónalos. Luego elige dónde aparecerán.</p>
        </header>
        <form method="POST" action="/admin/imagenes/subir" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
          @csrf
          <div class="lg:col-span-7 flex flex-col gap-3">
            <label for="upload-input" id="dropzone" class="relative flex flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-light-outline-variant bg-light-surface-container-low px-6 py-10 text-center cursor-pointer hover:border-light-primary/50 hover:bg-light-surface-container transition-colors duration-150">
              <input id="upload-input" type="file" name="imagenes[]" multiple required accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/quicktime" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
              <span class="w-12 h-12 rounded-full bg-light-surface-container-high text-light-primary inline-flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">upload</span>
              </span>
              <span class="flex flex-col gap-1">
                <span class="font-label text-label-lg text-light-on-surface">Arrastra imágenes o videos aquí</span>
                <span class="font-body text-body-md text-light-on-surface-variant">o haz clic para seleccionarlos (JPG, PNG, WEBP, GIF, MP4)</span>
              </span>
            </label>
            <div id="upload-preview" class="hidden grid-cols-2 sm:grid-cols-3 gap-3"></div>
          </div>

          <div class="lg:col-span-5 flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
              <label class="font-label text-label-sm text-light-on-surface">Mostrar en</label>
              <select name="destino" id="upload-destino" class="w-full bg-light-surface-container-lowest border border-light-outline-variant rounded-sm px-4 py-2.5 font-body text-body-md text-light-on-surface">
                <option value="Imagenes/Hero">Carrusel de inicio</option>
                <option value="Imagenes/Gallery" selected>Galería</option>
                <option value="__portada__">Portada de espacio</option>
                <option value="Imagenes">Otras / sin sección</option>
              </select>
            </div>

            <div id="upload-portada-wrap" class="hidden flex-col gap-1.5">
              <label class="font-label text-label-sm text-light-on-surface">¿Qué portada es?</label>
              <select name="portada_tipo" id="upload-portada-tipo" class="w-full bg-light-surface-container-lowest border border-light-outline-variant rounded-sm px-4 py-2.5 font-body text-body-md text-light-on-surface">
                <option value="" selected disabled>Selecciona un espacio</option>
                <option value="palapa">Palapa</option>
                <option value="jardin">Jardín</option>
                <option value="juegos">Zona de juegos</option>
                <option value="banos">Baños</option>
                <option value="cocina">Cocina</option>
                <option value="cancha">Cancha</option>
              </select>
              <p class="font-body text-label-sm text-light-on-surface-variant">La imagen se guardará y se asignará como portada de ese espacio.</p>
            </div>

            <div id="upload-caption-wrap" class="flex flex-col gap-1.5">
              <label class="font-label text-label-sm text-light-on-surface">Pie de foto (galería)</label>
              <input type="text" name="caption" id="upload-caption" maxlength="120" placeholder="Ej. Zona de juegos" class="w-full bg-light-surface-container-lowest border border-light-outline-variant rounded-sm px-4 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60">
              <p class="font-body text-label-sm text-light-on-surface-variant">Obligatorio cuando el destino es Galería.</p>
            </div>

            <button type="submit" class="inline-flex items-center justify-center gap-2 self-start rounded-full bg-light-primary text-light-on-primary px-6 py-3 font-label text-label-lg shadow-sm hover:bg-light-primary-container transition-colors">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload</span>
              <span>Subir archivos</span>
            </button>
          </div>
        </form>
      </section>

      <section class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-md flex flex-col gap-5">
        <header class="flex flex-col gap-1 border-b border-light-outline-variant pb-4">
          <h2 class="font-headline text-headline-md text-light-on-surface">Portadas de espacios</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Asigna aquí la foto de portada de cada espacio. Elige una imagen desde el inspector del servidor.</p>
        </header>
        @php
          $spaceSlots = [
            ['key' => 'palapa', 'label' => 'Palapa'],
            ['key' => 'jardin', 'label' => 'Jardín'],
            ['key' => 'juegos', 'label' => 'Zona de juegos'],
            ['key' => 'banos', 'label' => 'Baños'],
            ['key' => 'cocina', 'label' => 'Cocina'],
            ['key' => 'cancha', 'label' => 'Cancha'],
          ];
          $pickerGroups = [
            ['label' => 'Carrusel de inicio', 'items' => collect($heroImages ?? [])->filter(fn($img)=>empty($img['is_video']))->values()],
            ['label' => 'Galería', 'items' => collect($galleryImages ?? [])->filter(fn($img)=>empty($img['is_video']))->values()],
            ['label' => 'Otras imágenes', 'items' => collect($otherImages ?? [])->filter(fn($img)=>empty($img['is_video']))->values()],
          ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch">
          @foreach ($spaceSlots as $slot)
          @php $spaceSrc = $siteImages[$slot['key']] ?? ''; $spaceIsLogo = str_contains(strtolower($spaceSrc), 'logo'); $spaceExists = $spaceSrc !== ''; @endphp
          <div class="h-full rounded-xl border border-light-outline-variant bg-light-surface-container-low overflow-hidden flex flex-col">
            <div class="w-full aspect-[4/3] bg-light-surface-container-high/60 flex items-center justify-center overflow-hidden">
              @if ($spaceExists)
                <img src="{{ $spaceSrc }}" alt="Portada de {{ $slot['label'] }}" class="{{ $spaceIsLogo ? 'w-full h-full object-contain p-6' : 'w-full h-full object-cover' }}" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                <div class="hidden w-full h-full items-center justify-center flex-col gap-2 text-light-on-surface-variant">
                  <span class="material-symbols-outlined text-[28px]" aria-hidden="true">image_not_supported</span>
                  <span class="font-label text-label-sm">Imagen no disponible</span>
                </div>
              @else
                <div class="w-full h-full flex items-center justify-center flex-col gap-2 text-light-on-surface-variant">
                  <span class="material-symbols-outlined text-[28px]" aria-hidden="true">image</span>
                  <span class="font-label text-label-sm">Sin portada</span>
                </div>
              @endif
            </div>
            <div class="p-4 flex flex-col gap-3">
              <div class="flex items-center justify-between gap-2">
                <span class="font-title text-title-md text-light-on-surface">{{ $slot['label'] }}</span>
                <span class="rounded-full bg-light-surface-container text-light-primary px-2.5 py-0.5 font-label text-label-sm">Portada actual</span>
              </div>
              <p class="font-body text-label-sm text-light-on-surface-variant break-all">{{ $spaceSrc ?: 'Sin imagen asignada' }}</p>

              <form method="POST" action="/admin/imagenes/portada" class="flex flex-col gap-3 pt-1" data-cover-form>
                @csrf
                <input type="hidden" name="tipo" value="{{ $slot['key'] }}">
                <input type="hidden" name="path" id="cover-path-{{ $slot['key'] }}" value="">
                <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 min-h-[44px] flex items-center justify-between gap-3">
                  <span id="cover-picked-{{ $slot['key'] }}" class="font-label text-label-sm text-light-on-surface-variant truncate">Ninguna imagen seleccionada</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                  <button type="button" class="inline-flex items-center gap-2 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-2 font-label text-label-sm hover:border-light-primary hover:text-light-primary transition-colors duration-150" data-open-picker data-slot="{{ $slot['key'] }}" data-slot-label="{{ $slot['label'] }}">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">folder_open</span>
                    <span>Elegir imagen</span>
                  </button>
                  <button type="submit" id="cover-save-{{ $slot['key'] }}" disabled class="inline-flex items-center gap-2 rounded-full bg-light-primary text-light-on-primary px-4 py-2 font-label text-label-sm hover:bg-light-primary-container transition-colors duration-150 disabled:opacity-40 disabled:pointer-events-none">
                    <span>Guardar portada</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
          @endforeach
        </div>
      </section>

      <div id="file-picker-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
        <div id="file-picker-backdrop" class="absolute inset-0 bg-[#231917]/40"></div>
        <div class="relative max-w-5xl mx-auto my-8 md:my-12 px-4">
          <div class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-light-outline-variant flex items-center justify-between gap-4">
              <div class="flex flex-col gap-0.5">
                <h3 class="font-headline text-title-lg text-light-on-surface">Inspector de imágenes</h3>
                <p class="font-body text-body-md text-light-on-surface-variant">Elige una imagen del servidor para <span id="file-picker-slot-label" class="font-label text-light-on-surface">este espacio</span>.</p>
              </div>
              <button type="button" id="file-picker-close" class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low" aria-label="Cerrar">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
              </button>
            </div>
            <div class="p-6 max-h-[70vh] overflow-y-auto flex flex-col gap-6">
              @php $pickerHasItems = false; foreach($pickerGroups as $g){ if(count($g['items'])>0){ $pickerHasItems=true; break; } } @endphp
              @if (! $pickerHasItems)
                <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-low p-6 text-center font-body text-body-md text-light-on-surface-variant">No hay imágenes disponibles en el servidor. Sube una imagen primero.</div>
              @else
                @foreach ($pickerGroups as $group)
                  @if (count($group['items']) > 0)
                  <div class="flex flex-col gap-3">
                    <h4 class="font-label text-label-lg text-light-on-surface">{{ $group['label'] }}</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                      @foreach ($group['items'] as $img)
                        @php $pickerIsLogo = str_contains(strtolower($img['name'] ?? $img['url']), 'logo'); $optPath = ltrim($img['url'], '/'); @endphp
                        <button type="button" class="file-picker-item group rounded-xl border border-light-outline-variant bg-light-surface-container-low overflow-hidden text-left hover:border-light-primary/50 transition-colors duration-150" data-pick-path="{{ $optPath }}" data-pick-name="{{ $img['name'] }}">
                          <div class="aspect-[4/3] bg-light-surface-container-high/60 flex items-center justify-center overflow-hidden">
                            <img src="{{ $img['url'] }}" alt="{{ $img['name'] }}" class="{{ $pickerIsLogo ? 'w-full h-full object-contain p-4' : 'w-full h-full object-cover' }}" loading="lazy">
                          </div>
                          <div class="p-2.5">
                            <span class="block font-label text-label-sm text-light-on-surface truncate">{{ $img['name'] }}</span>
                          </div>
                        </button>
                      @endforeach
                    </div>
                  </div>
                  @endif
                @endforeach
              @endif
            </div>
          </div>
        </div>
      </div>

      @php
        $sections = [
          ['id' => 'seccion-hero', 'title' => 'Carrusel de inicio', 'desc' => 'Fotos del fondo del inicio. Se recomiendan imágenes horizontales de buena calidad.', 'items' => $heroImages, 'empty' => 'No hay imágenes en el carrusel de inicio.', 'showCaption' => false],
          ['id' => 'seccion-galeria', 'title' => 'Galería', 'desc' => 'Imágenes y videos que aparecen en la galería del sitio.', 'items' => $galleryImages, 'empty' => 'No hay imágenes en Galería.', 'showCaption' => true],
          ['id' => 'seccion-otras', 'title' => 'Otras imágenes', 'desc' => 'Archivos sueltos como el logo.', 'items' => $otherImages, 'empty' => 'No hay otras imágenes.', 'showCaption' => false],
        ];
      @endphp

      @foreach ($sections as $section)
      <section id="{{ $section['id'] }}" class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-md flex flex-col gap-5 scroll-mt-24">
        <header class="flex flex-col gap-1 border-b border-light-outline-variant pb-4">
          <div class="flex items-center justify-between gap-3">
            <h2 class="font-headline text-headline-md text-light-on-surface">{{ $section['title'] }}</h2>
            <span class="rounded-full bg-light-surface-container px-3 py-1 font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ count($section['items']) }} archivo(s)</span>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">{{ $section['desc'] }}</p>
        </header>

        @if (count($section['items']) === 0)
          <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-low p-6 text-center font-body text-body-md text-light-on-surface-variant">{{ $section['empty'] }}</div>
        @else
          <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch">
            @foreach ($section['items'] as $img)
              @php $isLogo = !$img['is_video'] && str_contains(strtolower($img['name'] ?? $img['url']), 'logo'); @endphp
              <div class="h-full rounded-xl border border-light-outline-variant bg-light-surface-container-low overflow-hidden flex flex-col">
                @if ($img['is_video'])
                  <video src="{{ $img['url'] }}" class="w-full aspect-[4/3] object-cover bg-black" controls preload="metadata"></video>
                @elseif ($isLogo)
                  <div class="w-full aspect-[4/3] bg-light-surface-container-high/60 flex items-center justify-center overflow-hidden">
                    <img src="{{ $img['url'] }}" alt="{{ $img['name'] }}" class="w-full h-full object-contain p-6" loading="lazy">
                  </div>
                @else
                  <img src="{{ $img['url'] }}" alt="{{ $img['name'] }}" class="w-full aspect-[4/3] object-cover bg-light-surface-container" loading="lazy">
                @endif
                <div class="p-4 flex flex-col gap-4 flex-1">
                  <div class="flex flex-col gap-1.5">
                    <span class="font-title text-title-md text-light-on-surface break-all">{{ $img['name'] }}</span>
                    <span class="font-label text-label-sm text-light-on-surface-variant break-all">{{ $img['url'] }}</span>
                    <div class="flex flex-wrap gap-1.5 mt-1">
                      @php
                        $slotLabels = ['palapa'=>'Palapa','jardin'=>'Jardín','juegos'=>'Zona de juegos','banos'=>'Baños','cocina'=>'Cocina','cancha'=>'Cancha'];
                      @endphp
                      @foreach ($slotLabels as $k => $lbl)
                        @if (($siteImages[$k] ?? '') === $img['url'])
                          <span class="rounded-full bg-light-surface-container text-light-primary px-2.5 py-0.5 font-label text-label-sm">Portada: {{ $lbl }}</span>
                        @endif
                      @endforeach
                      @if (!empty($galleryCaptions[ltrim($img['url'], '/')] ))
                        <span class="rounded-full bg-light-secondary-container text-light-on-secondary-container px-2.5 py-0.5 font-label text-label-sm">Pie: {{ $galleryCaptions[ltrim($img['url'], '/')] }}</span>
                      @endif
                    </div>
                  </div>

                  <div class="flex flex-col gap-3 pt-3 border-t border-light-outline-variant mt-auto">
                    @if ($section['showCaption'])
                    <form method="POST" action="/admin/imagenes/caption" class="flex items-end gap-2">
                      @csrf
                      <input type="hidden" name="path" value="{{ ltrim($img['url'], '/') }}">
                      <div class="flex-1 min-w-0 flex flex-col gap-1">
                        <label class="font-label text-[11px] leading-4 text-light-on-surface-variant">Pie de foto (galería)</label>
                        <input type="text" name="caption" maxlength="120" value="{{ $galleryCaptions[ltrim($img['url'], '/')] ?? '' }}" placeholder="Ej. Zona de juegos" class="w-full min-w-0 bg-light-surface-container-lowest border border-light-outline-variant rounded-sm px-2.5 py-2 font-body text-label-sm text-light-on-surface placeholder:text-light-on-surface-variant/60">
                      </div>
                      <button type="submit" class="shrink-0 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-label-sm hover:border-light-primary hover:text-light-primary transition-colors duration-150">Guardar</button>
                    </form>
                    @endif

                    <div class="flex items-center justify-end pt-1">
                      <form method="POST" action="/admin/imagenes/eliminar" onsubmit="return confirm('¿Eliminar esta imagen? Esta acción no se puede deshacer.');">
                        @csrf
                        <input type="hidden" name="path" value="{{ ltrim($img['url'], '/') }}">
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-full px-2 py-1.5 font-label text-label-sm text-light-error hover:bg-light-error-container/50 transition-colors duration-150">
                          <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span><span>Eliminar</span>
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </section>
      @endforeach
    </main>

    <footer class="bg-light-surface-container-low border-t border-light-outline-variant mt-auto">
      <div class="max-w-7xl mx-auto px-6 lg:px-12 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2.5">
          <img src="/Imagenes/logoRC.png" alt="Rancho La Chula" class="h-10 w-auto">
          <span class="font-headline text-title-md text-light-on-surface">Rancho La Chula</span>
          <span class="font-body text-body-md text-light-on-surface-variant">· Administración del sitio web</span>
        </div>
        <div class="flex items-center gap-6">
          <a href="/admin" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Resumen y agenda</a>
          <a href="/admin#seguridad" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Seguridad</a>
        </div>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      var destino = document.getElementById('upload-destino');
      var portadaWrap = document.getElementById('upload-portada-wrap');
      var portadaTipo = document.getElementById('upload-portada-tipo');
      var captionWrap = document.getElementById('upload-caption-wrap');
      var captionInput = document.getElementById('upload-caption');

      function syncUploadFields() {
        if (!destino) return;
        var v = destino.value;
        var isGallery = v === 'Imagenes/Gallery';
        var isPortada = v === '__portada__';

        if (captionWrap) {
          captionWrap.classList.toggle('hidden', !isGallery);
          captionWrap.classList.toggle('flex', isGallery);
        }
        if (captionInput) {
          captionInput.required = isGallery;
          if (!isGallery) captionInput.value = captionInput.value; // keep value harmless
        }

        if (portadaWrap) {
          portadaWrap.classList.toggle('hidden', !isPortada);
          portadaWrap.classList.toggle('flex', isPortada);
        }
        if (portadaTipo) {
          portadaTipo.required = isPortada;
          if (!isPortada) portadaTipo.value = '';
        }
      }
      if (destino) {
        destino.addEventListener('change', syncUploadFields);
        syncUploadFields();
      }

      var pickerModal = document.getElementById('file-picker-modal');
      var pickerBackdrop = document.getElementById('file-picker-backdrop');
      var pickerClose = document.getElementById('file-picker-close');
      var pickerSlotLabel = document.getElementById('file-picker-slot-label');
      var activePickerSlot = null;

      function openPicker(slot, label) {
        activePickerSlot = slot;
        if (pickerSlotLabel) pickerSlotLabel.textContent = label || 'este espacio';
        if (pickerModal) { pickerModal.classList.remove('hidden'); pickerModal.setAttribute('aria-hidden', 'false'); }
      }
      function closePicker() {
        activePickerSlot = null;
        if (pickerModal) { pickerModal.classList.add('hidden'); pickerModal.setAttribute('aria-hidden', 'true'); }
      }
      document.querySelectorAll('[data-open-picker]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          openPicker(btn.getAttribute('data-slot'), btn.getAttribute('data-slot-label'));
        });
      });
      document.querySelectorAll('.file-picker-item').forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (!activePickerSlot) return;
          var path = btn.getAttribute('data-pick-path') || '';
          var name = btn.getAttribute('data-pick-name') || path;
          var pathInput = document.getElementById('cover-path-' + activePickerSlot);
          var labelEl = document.getElementById('cover-picked-' + activePickerSlot);
          var saveBtn = document.getElementById('cover-save-' + activePickerSlot);
          if (pathInput) pathInput.value = path;
          if (labelEl) { labelEl.textContent = name; labelEl.className = 'font-label text-label-sm text-light-on-surface truncate'; }
          if (saveBtn) saveBtn.disabled = !path;
          closePicker();
        });
      });
      if (pickerClose) pickerClose.addEventListener('click', closePicker);
      if (pickerBackdrop) pickerBackdrop.addEventListener('click', closePicker);
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closePicker(); });

      var input = document.getElementById('upload-input');
      var dropzone = document.getElementById('dropzone');
      var preview = document.getElementById('upload-preview');
      if (input && dropzone && preview) {
        function renderPreviews(files) {
          preview.innerHTML = '';
          if (!files || !files.length) { preview.classList.add('hidden'); preview.classList.remove('grid'); return; }
          preview.classList.remove('hidden');
          preview.classList.add('grid');
          Array.prototype.slice.call(files).forEach(function (file) {
            var card = document.createElement('div');
            card.className = 'rounded-lg border border-light-outline-variant bg-light-surface-container-low overflow-hidden';
            var thumb = document.createElement('div');
            thumb.className = 'aspect-[4/3] bg-light-surface-container-high/60 flex items-center justify-center overflow-hidden';
            if (file.type && file.type.indexOf('image/') === 0) {
              var img = document.createElement('img');
              img.className = 'w-full h-full object-cover';
              img.alt = file.name;
              img.src = URL.createObjectURL(file);
              thumb.appendChild(img);
            } else {
              var icon = document.createElement('span');
              icon.className = 'material-symbols-outlined text-[28px] text-light-on-surface-variant';
              icon.textContent = 'videocam';
              thumb.appendChild(icon);
            }
            var meta = document.createElement('div');
            meta.className = 'px-2.5 py-2';
            var name = document.createElement('p');
            name.className = 'font-label text-label-sm text-light-on-surface truncate';
            name.textContent = file.name;
            meta.appendChild(name);
            card.appendChild(thumb);
            card.appendChild(meta);
            preview.appendChild(card);
          });
        }
        input.addEventListener('change', function () { renderPreviews(input.files); });
        ['dragenter','dragover'].forEach(function(evt){
          dropzone.addEventListener(evt, function(e){ e.preventDefault(); dropzone.classList.add('border-light-primary','bg-light-surface-container'); });
        });
        ['dragleave','drop'].forEach(function(evt){
          dropzone.addEventListener(evt, function(e){ e.preventDefault(); dropzone.classList.remove('border-light-primary','bg-light-surface-container'); });
        });
        dropzone.addEventListener('drop', function(e){
          if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            renderPreviews(input.files);
          }
        });
      }

    })();
  </script>
</body>
</html>
