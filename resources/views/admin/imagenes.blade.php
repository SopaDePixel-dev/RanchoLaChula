<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Imágenes del sitio — Admin Rancho La Chula</title>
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

      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="flex flex-col gap-1">
          <h1 class="font-display text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Administrador de imágenes del sitio web</h1>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Sube, organiza y elimina las fotos que se usan en el carrusel principal y la galería del rancho.</p>
        </div>
      </div>

      <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-stretch">
        <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Fotos en carrusel (Hero)</span>
            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ count($heroImages) }}</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-surface-container text-light-primary inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">view_carousel</span></span>
        </div>
        <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Fotos en galería</span>
            <span class="font-headline text-headline-lg text-light-secondary tabular-nums">{{ count($galleryImages) }}</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">photo_library</span></span>
        </div>
        <div class="h-full rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-5 flex items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant">Otras imágenes</span>
            <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ count($otherImages) }}</span>
          </div>
          <span class="w-11 h-11 rounded-full bg-light-surface-container-low text-light-on-surface-variant inline-flex items-center justify-center"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">folder_open</span></span>
        </div>
      </section>

      <section class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-md flex flex-col gap-5">
        <header class="flex flex-col gap-1 border-b border-light-outline-variant pb-4">
          <h2 class="font-headline text-headline-md text-light-on-surface">Portadas de espacios</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Estas son las fotos que se muestran en la sección “Espacios” del inicio. Para cambiar una, usa el botón <strong>Usar como portada</strong> en cualquier imagen de abajo.</p>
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
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 items-stretch">
          @foreach ($spaceSlots as $slot)
          <div class="h-full rounded-xl border border-light-outline-variant bg-light-surface-container-low overflow-hidden flex flex-col">
            <img src="{{ $siteImages[$slot['key']] ?? '' }}" alt="Foto actual de {{ $slot['label'] }}" class="w-full h-44 object-cover bg-light-surface-container">
            <div class="p-4 flex flex-col gap-1.5">
              <div class="flex items-center justify-between gap-2">
                <span class="font-title text-title-md text-light-on-surface">{{ $slot['label'] }}</span>
                <span class="rounded-full bg-light-surface-container text-light-primary px-2.5 py-0.5 font-label text-label-sm">Portada actual</span>
              </div>
              <p class="font-body text-label-sm text-light-on-surface-variant break-all">{{ $siteImages[$slot['key']] ?? '' }}</p>
            </div>
          </div>
          @endforeach
        </div>
      </section>

            <section class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-md flex flex-col gap-5">
        <header class="flex flex-col gap-1 border-b border-light-outline-variant pb-4">
          <h2 class="font-headline text-headline-md text-light-on-surface">Subir imágenes</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Selecciona una o varias imágenes y elige dónde aparecerán en la página. Si es para la galería, puedes escribir el texto que saldrá en el pie de la foto.</p>
        </header>
        <form method="POST" action="/admin/imagenes/subir" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
          @csrf
          <div class="md:col-span-4 flex flex-col gap-1.5">
            <label class="font-label text-label-sm text-light-on-surface">Archivos (JPG, PNG, WEBP, GIF, MP4)</label>
            <input type="file" name="imagenes[]" multiple required accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/quicktime" class="block w-full text-sm text-light-on-surface-variant file:mr-3 file:rounded-full file:border-0 file:bg-light-secondary-container file:px-4 file:py-2 file:font-label file:text-label-sm file:text-light-on-secondary-container hover:file:opacity-90">
          </div>
          <div class="md:col-span-3 flex flex-col gap-1.5">
            <label class="font-label text-label-sm text-light-on-surface">Mostrar en</label>
            <select name="destino" class="w-full bg-light-surface-container-lowest border border-light-outline-variant rounded-sm px-4 py-2.5 font-body text-body-md text-light-on-surface">
              <option value="Imagenes/Hero">Carrusel principal (Hero)</option>
              <option value="Imagenes/Gallery" selected>Galería</option>
              <option value="Imagenes">Otras / sin sección</option>
            </select>
          </div>
          <div class="md:col-span-3 flex flex-col gap-1.5">
            <label class="font-label text-label-sm text-light-on-surface">Pie de foto (opcional)</label>
            <input type="text" name="caption" maxlength="120" placeholder="Ej. Zona de juegos" class="w-full bg-light-surface-container-lowest border border-light-outline-variant rounded-sm px-4 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60">
          </div>
          <div class="md:col-span-2">
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-light-primary text-light-on-primary px-5 py-3 font-label text-label-lg shadow-sm hover:bg-light-primary-container transition-colors">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload</span>
              <span>Subir</span>
            </button>
          </div>
        </form>
      </section>

      @php
        $sections = [
          ['title' => 'Carrusel principal (Hero)', 'desc' => 'Estas imágenes aparecen en el fondo del inicio. Se recomienda usar fotos horizontales de buena calidad.', 'items' => $heroImages, 'empty' => 'No hay imágenes en Hero.'],
          ['title' => 'Galería', 'desc' => 'Estas imágenes/videos aparecen en la sección de galería del sitio.', 'items' => $galleryImages, 'empty' => 'No hay imágenes en Galería.'],
          ['title' => 'Otras imágenes', 'desc' => 'Imágenes sueltas (logo, etc.). Puedes copiarlas a Hero o Galería.', 'items' => $otherImages, 'empty' => 'No hay otras imágenes.'],
        ];
      @endphp

      @foreach ($sections as $section)
      <section class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-md flex flex-col gap-5">
        <header class="flex flex-col gap-1 border-b border-light-outline-variant pb-4">
          <div class="flex items-center justify-between gap-3">
            <h2 class="font-headline text-headline-md text-light-on-surface">{{ $section['title'] }}</h2>
            <span class="rounded-full bg-light-surface-container px-3 py-1 font-label text-label-sm text-light-on-surface-variant">{{ count($section['items']) }} archivo(s)</span>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">{{ $section['desc'] }}</p>
        </header>

        @if (count($section['items']) === 0)
          <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-low p-6 text-center font-body text-body-md text-light-on-surface-variant">{{ $section['empty'] }}</div>
        @else
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
            @foreach ($section['items'] as $img)
              <div class="h-full rounded-xl border border-light-outline-variant bg-light-surface-container-low overflow-hidden flex flex-col">
                @if ($img['is_video'])
                  <video src="{{ $img['url'] }}" class="w-full h-44 object-cover bg-black" controls preload="metadata"></video>
                @else
                  <img src="{{ $img['url'] }}" alt="{{ $img['name'] }}" class="w-full h-44 object-cover" loading="lazy">
                @endif
                <div class="p-4 flex flex-col gap-3 flex-1 justify-between">
                  <div class="flex flex-col gap-1">
                    <span class="font-title text-title-md text-light-on-surface break-all">{{ $img['name'] }}</span>
                    <span class="font-label text-label-sm text-light-on-surface-variant">{{ $img['url'] }}</span>
                    <div class="flex flex-wrap gap-1 mt-1">
                      @php
                        $slotLabels = ['palapa'=>'Palapa','jardin'=>'Jardín','juegos'=>'Zona de juegos','banos'=>'Baños','cocina'=>'Cocina','cancha'=>'Cancha'];
                      @endphp
                      @foreach ($slotLabels as $k => $lbl)
                        @if (($siteImages[$k] ?? '') === $img['url'])
                          <span class="rounded-full bg-light-surface-container text-light-primary px-2.5 py-0.5 font-label text-label-sm">Portada: {{ $lbl }}</span>
                        @endif
                      @endforeach
                      @if (!empty($galleryCaptions[ltrim($img['url'], '/')]))
                        <span class="rounded-full bg-light-secondary-container text-light-on-secondary-container px-2.5 py-0.5 font-label text-label-sm">Pie: {{ $galleryCaptions[ltrim($img['url'], '/')] }}</span>
                      @endif
                    </div>
                  </div>
                  <div class="flex flex-col gap-1.5 pt-2 border-t border-light-outline-variant">
                    @if (! $img['is_video'])
                    <form method="POST" action="/admin/imagenes/portada" class="flex gap-1.5 items-end">
                      @csrf
                      <input type="hidden" name="path" value="{{ ltrim($img['url'], '/') }}">
                      <div class="flex-1 min-w-0">
                        <label class="font-label text-[11px] text-light-on-surface-variant">Usar como portada de</label>
                        <select name="tipo" class="w-full bg-light-surface-container-lowest border border-light-outline-variant rounded-sm px-2 py-1.5 font-label text-label-sm text-light-on-surface">
                          <option value="palapa">Palapa</option>
                          <option value="jardin">Jardín</option>
                          <option value="juegos">Zona de juegos</option>
                          <option value="banos">Baños</option>
                          <option value="cocina">Cocina</option>
                          <option value="cancha">Cancha</option>
                        </select>
                      </div>
                      <button type="submit" class="shrink-0 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-1.5 font-label text-label-sm hover:border-light-primary">Aplicar</button>
                    </form>
                    @endif

                    <form method="POST" action="/admin/imagenes/caption" class="flex flex-col gap-1.5">
                      @csrf
                      <input type="hidden" name="path" value="{{ ltrim($img['url'], '/') }}">
                      <label class="font-label text-[11px] text-light-on-surface-variant">Pie de foto (galería)</label>
                      <div class="flex gap-1.5">
                        <input type="text" name="caption" maxlength="120" value="{{ $galleryCaptions[ltrim($img['url'], '/')] ?? '' }}" placeholder="Ej. Evento, Zona de juegos..." class="w-full min-w-0 bg-light-surface-container-lowest border border-light-outline-variant rounded-sm px-2.5 py-1.5 font-body text-label-sm text-light-on-surface placeholder:text-light-on-surface-variant/60">
                        <button type="submit" class="shrink-0 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-1.5 font-label text-label-sm hover:border-light-primary">Guardar</button>
                      </div>
                    </form>

                    <div class="grid grid-cols-2 gap-1.5">
                      <form method="POST" action="/admin/imagenes/mover">
                        @csrf
                        <input type="hidden" name="path" value="{{ ltrim($img['url'], '/') }}">
                        <input type="hidden" name="destino" value="Imagenes/Hero">
                        <button type="submit" class="w-full rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-2.5 py-1.5 font-label text-label-sm hover:border-light-primary">A Hero</button>
                      </form>
                      <form method="POST" action="/admin/imagenes/mover">
                        @csrf
                        <input type="hidden" name="path" value="{{ ltrim($img['url'], '/') }}">
                        <input type="hidden" name="destino" value="Imagenes/Gallery">
                        <button type="submit" class="w-full rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-2.5 py-1.5 font-label text-label-sm hover:border-light-primary">A Galería</button>
                      </form>
                    </div>
                    <form method="POST" action="/admin/imagenes/eliminar" onsubmit="return confirm('¿Eliminar esta imagen? Esta acción no se puede deshacer.');">
                      @csrf
                      <input type="hidden" name="path" value="{{ ltrim($img['url'], '/') }}">
                      <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-full bg-light-error-container text-light-on-error-container px-3 py-1.5 font-label text-label-sm hover:opacity-90">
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
          <span class="font-body text-body-md text-light-on-surface-variant">· Administración de sitio web</span>
        </div>
        <div class="flex items-center gap-6">
          <a href="/admin" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Resumen y agenda</a>
          <a href="/admin#seguridad" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">Seguridad</a>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>