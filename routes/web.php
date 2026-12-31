<?php

use App\Models\BlockedDate;
use App\Models\Cotizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

$parseFechaEs = function (?string $fecha): ?string {
    if (! $fecha) return null;
    $meses = [
        'enero' => 1, 'febrero' => 2, 'marzo' => 3, 'abril' => 4, 'mayo' => 5, 'junio' => 6,
        'julio' => 7, 'agosto' => 8, 'septiembre' => 9, 'setiembre' => 9, 'octubre' => 10, 'noviembre' => 11, 'diciembre' => 12,
    ];
    $s = mb_strtolower(trim($fecha));
    if (preg_match('/(\d{1,2})\s+de\s+([a-záéíóú]+)\s+de\s+(\d{4})/u', $s, $m)) {
        $mes = $meses[$m[2]] ?? null;
        if ($mes) {
            return sprintf('%04d-%02d-%02d', (int) $m[3], $mes, (int) $m[1]);
        }
    }
    if (preg_match('/(\d{4})-(\d{2})-(\d{2})/', $s, $m)) {
        return $m[0];
    }
    return null;
};

Route::get('/', function () {
    return view('welcome');
});

Route::get('/disponibilidad', function () {
    $blockedDates = \App\Models\BlockedDate::query()->pluck('fecha')->map(fn($d) => \Illuminate\Support\Carbon::parse($d)->format('Y-m-d'))->values();
    return view('disponibilidad', ['blockedDates' => $blockedDates]);
});

Route::middleware('throttle:10,1')->post('/cotizacion', function (Request $request) use ($parseFechaEs) {
    $data = $request->validate([
        'fecha' => ['required', 'string', 'max:50'],
        'nombre' => ['required', 'string', 'max:120'],
        'correo' => ['required', 'email', 'max:120'],
        'telefono' => ['required', 'string', 'max:40'],
        'invitados' => ['required', 'string', 'max:20'],
        'tiempo_extra' => ['nullable', 'string', 'max:60'],
        'extras' => ['nullable', 'string', 'max:255'],
        'notas' => ['nullable', 'string', 'max:2000'],
        'disponibilidad' => ['nullable', 'string', 'max:40'],
        'fecha_iso' => ['nullable', 'date_format:Y-m-d'],
    ]);

    $fechaIso = $data['fecha_iso'] ?? $parseFechaEs($data['fecha']);
    if ($fechaIso) {
        $esPasada = $fechaIso < now()->toDateString();
        $estaBloqueada = \App\Models\BlockedDate::where('fecha', $fechaIso)->exists();
        if ($esPasada || $estaBloqueada) {
            return response()->json([
                'ok' => false,
                'message' => $esPasada ? 'La fecha seleccionada ya pasó. Elige otra fecha.' : 'Esa fecha ya no está disponible. Por favor elige otra fecha.',
            ], 422);
        }
    }

    $fingerprint = 'cotizacion:' . sha1(json_encode([
        $data['fecha'],
        mb_strtolower($data['correo']),
        preg_replace('/\D+/', '', $data['telefono']),
        $data['invitados'],
        $data['tiempo_extra'] ?? '',
        $data['extras'] ?? '',
        $data['notas'] ?? '',
    ]));

    if (! Cache::add($fingerprint, true, now()->addMinutes(10))) {
        return response()->json(['ok' => true, 'duplicate' => true]);
    }

    $cotizacion = Cotizacion::create([
        'fecha_evento' => $data['fecha'],
        'fecha_evento_date' => $fechaIso,
        'nombre' => $data['nombre'],
        'correo' => $data['correo'],
        'telefono' => $data['telefono'],
        'invitados' => $data['invitados'],
        'tiempo_extra' => $data['tiempo_extra'] ?? null,
        'extras' => $data['extras'] ?? null,
        'notas' => $data['notas'] ?? null,
        'disponibilidad' => $data['disponibilidad'] ?? null,
        'estado' => 'en_progreso',
    ]);

    $ownerEmail = config('services.cotizacion.to_email', env('QUOTE_TO_EMAIL'));
    $mailData = $data;

    try {
        if ($ownerEmail) {
            Mail::send('emails.cotizacion-admin', ['data' => $mailData], function ($message) use ($ownerEmail, $data) {
                $message->to($ownerEmail)
                    ->replyTo($data['correo'], $data['nombre'])
                    ->subject('Nueva cotización - Rancho La Chula (' . $data['fecha'] . ')');
            });
        }

        Mail::send('emails.cotizacion-cliente', ['data' => $mailData], function ($message) use ($data) {
            $message->to($data['correo'], $data['nombre'])
                ->subject('Solicitud de cotización en progreso - Rancho La Chula');
        });
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error('Error enviando correo de cotizacion', ['id' => $cotizacion->id, 'error' => $e->getMessage()]);
    }

    return response()->json(['ok' => true, 'id' => $cotizacion->id]);
});

Route::get('/admin/login', function (Request $request) {
    // Al abrir login, cerrar sesión activa para poder iniciar de nuevo
    if (session('admin_logged_in')) {
        $request->session()->forget(['admin_logged_in', 'admin_user']);
    }
    return view('admin.login');
})->name('admin.login');

Route::middleware('throttle:5,1')->post('/admin/login', function (Request $request) {
    $credentials = $request->validate([
        'usuario' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $username = trim($credentials['usuario']);
    $admin = \App\Models\AdminUser::where('username', $username)->first();

    // Compatibilidad: si no hay usuarios en BD, usar .env
    if (! $admin && \App\Models\AdminUser::count() === 0) {
        $envUser = env('ADMIN_USER', 'admin');
        $envPass = env('ADMIN_PASSWORD', 'rancho2026');
        if ($username === $envUser && hash_equals($envPass, $credentials['password'])) {
            $admin = \App\Models\AdminUser::create([
                'name' => 'Administrador',
                'email' => $envUser . '@rancholachula.local',
                'username' => $envUser,
                'password' => \Illuminate\Support\Facades\Hash::make($envPass),
                'role' => 'Propietario',
                'active' => true,
                'password_updated_at' => now(),
            ]);
        }
    }

    $ok = $admin && $admin->active && \Illuminate\Support\Facades\Hash::check($credentials['password'], $admin->password);

    \App\Models\AdminLoginLog::create([
        'admin_user_id' => $admin?->id,
        'username' => $username,
        'name' => $admin?->name ?? $username,
        'ip' => $request->ip(),
        'user_agent' => substr((string) $request->userAgent(), 0, 250),
        'successful' => $ok,
    ]);

    if ($ok) {
        $admin->update(['last_login_at' => now()]);
        $request->session()->regenerate();
        session([
            'admin_logged_in' => true,
            'admin_user' => $admin->username,
            'admin_user_id' => $admin->id,
            'admin_name' => $admin->name,
            'admin_role' => $admin->role,
        ]);
        return redirect('/admin');
    }

    return back()->withErrors(['usuario' => 'Usuario o contraseña incorrectos.'])->onlyInput('usuario');
});

Route::post('/admin/logout', function (Request $request) {
    $request->session()->forget(['admin_logged_in', 'admin_user', 'admin_user_id', 'admin_name', 'admin_role']);
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/admin/login');
});

Route::get('/admin', function () {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }

    // Auto-archivar eventos confirmados cuya fecha ya pasó
    $hoy = now()->toDateString();
    $pasados = Cotizacion::query()
        ->where('estado', 'confirmada')
        ->whereNotNull('fecha_evento_date')
        ->whereDate('fecha_evento_date', '<', $hoy)
        ->get();
    foreach ($pasados as $c) {
        $c->update(['estado' => 'archivada']);
        BlockedDate::where('cotizacion_id', $c->id)->delete();
    }

    $cotizaciones = Cotizacion::query()->latest()->get();
    $blockedDates = BlockedDate::query()->get();
    $admins = \App\Models\AdminUser::query()->orderByDesc('id')->get();
    $logs = \App\Models\AdminLoginLog::query()->latest()->limit(50)->get();

    return view('admin.dashboard', [
        'cotizaciones' => $cotizaciones,
        'blockedDates' => $blockedDates,
        'admins' => $admins,
        'logs' => $logs,
    ]);
});

Route::post('/admin/cotizaciones/{cotizacion}/estado', function (Request $request, Cotizacion $cotizacion) use ($parseFechaEs) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }

    $data = $request->validate([
        'estado' => ['required', 'string', 'in:en_progreso,confirmada,cancelada,archivada'],
    ]);

    $actual = $cotizacion->estado;
    $nuevo = $data['estado'];

    $permitido = match ($actual) {
        'en_progreso' => in_array($nuevo, ['confirmada', 'cancelada'], true),
        'confirmada' => in_array($nuevo, ['cancelada'], true),
        'cancelada' => in_array($nuevo, ['archivada', 'en_progreso'], true),
        'archivada' => false,
        default => false,
    };

    if (! $permitido) {
        return back()->with('status', 'No se puede cambiar ese estado.');
    }

    $cotizacion->update(['estado' => $nuevo]);

    $fecha = $cotizacion->fecha_evento_date?->format('Y-m-d') ?? $parseFechaEs($cotizacion->fecha_evento);
    if ($fecha) {
        if ($nuevo === 'confirmada') {
            BlockedDate::updateOrCreate(
                ['fecha' => $fecha],
                ['motivo' => $cotizacion->nombre . ' · ' . $cotizacion->invitados . ' inv.', 'cotizacion_id' => $cotizacion->id]
            );
        } else {
            BlockedDate::where('fecha', $fecha)->where('cotizacion_id', $cotizacion->id)->delete();
        }
    }

    $mailData = [
        'fecha' => $cotizacion->fecha_evento,
        'nombre' => $cotizacion->nombre,
        'correo' => $cotizacion->correo,
        'telefono' => $cotizacion->telefono,
        'invitados' => $cotizacion->invitados,
        'tiempo_extra' => $cotizacion->tiempo_extra,
        'extras' => $cotizacion->extras,
        'notas' => $cotizacion->notas,
    ];

    try {
        if ($nuevo === 'confirmada' && !empty($cotizacion->correo) && filter_var($cotizacion->correo, FILTER_VALIDATE_EMAIL)) {
            Mail::send('emails.cotizacion-confirmada', ['data' => $mailData], function ($message) use ($mailData) {
                $message->to($mailData['correo'], $mailData['nombre'])
                    ->subject('¡Tu evento fue confirmado! - Rancho La Chula');
            });
        }
        if ($nuevo === 'cancelada' && !empty($cotizacion->correo) && filter_var($cotizacion->correo, FILTER_VALIDATE_EMAIL)) {
            Mail::send('emails.cotizacion-cancelada', ['data' => $mailData], function ($message) use ($mailData) {
                $message->to($mailData['correo'], $mailData['nombre'])
                    ->subject('Tu evento fue cancelado - Rancho La Chula');
            });
        }
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error('Error enviando correo de cambio de estado', ['id' => $cotizacion->id, 'estado' => $nuevo, 'error' => $e->getMessage()]);
    }

    $msg = match ($nuevo) {
        'confirmada' => 'Evento confirmado, fecha bloqueada y correo de confirmación enviado al cliente.',
        'cancelada' => 'Evento cancelado y correo enviado al cliente.',
        'archivada' => 'Evento archivado.',
        'en_progreso' => 'Evento reactivado.',
        default => 'Estado actualizado.',
    };

    return back()->with('status', $msg);
});

Route::post('/admin/cotizaciones/{cotizacion}/eliminar', function (Cotizacion $cotizacion) use ($parseFechaEs) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }

    $fecha = $cotizacion->fecha_evento_date?->format('Y-m-d') ?? $parseFechaEs($cotizacion->fecha_evento);
    $yaPaso = $fecha ? $fecha < now()->toDateString() : false;

    if ($cotizacion->estado !== 'archivada' || ! $yaPaso) {
        return back()->with('status', 'Solo se pueden eliminar eventos archivados cuya fecha ya pasó.');
    }

    if ($fecha) {
        BlockedDate::where('fecha', $fecha)->where('cotizacion_id', $cotizacion->id)->delete();
    }
    $cotizacion->delete();

    return back()->with('status', 'Evento eliminado.');
});

Route::post('/admin/fechas/toggle', function (Request $request) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }

    $data = $request->validate([
        'fecha' => ['required', 'date_format:Y-m-d'],
        'motivo' => ['nullable', 'string', 'max:255'],
    ]);

    $existing = BlockedDate::where('fecha', $data['fecha'])->first();
    if ($existing) {
        $existing->delete();
        return back()->with('status', 'Fecha liberada.');
    }

    BlockedDate::create([
        'fecha' => $data['fecha'],
        'motivo' => $data['motivo'] ?: 'Bloqueo manual del administrador',
    ]);

    return back()->with('status', 'Fecha bloqueada.');
});


Route::get('/admin/imagenes', function () {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }

    $scan = function (string $dir, string $label, string $dest) {
        $path = public_path($dir);
        if (! is_dir($path)) return [];
        $files = collect(\Illuminate\Support\Facades\File::files($path))
            ->filter(fn($f) => preg_match('/\.(jpg|jpeg|png|webp|gif|mp4|mov)$/i', $f->getFilename()))
            ->sortByDesc(fn($f) => $f->getMTime())
            ->values()
            ->map(fn($f) => [
                'name' => $f->getFilename(),
                'url' => '/' . trim($dir, '/') . '/' . $f->getFilename(),
                'section' => $label,
                'dest' => $dest,
                'is_video' => preg_match('/\.(mp4|mov)$/i', $f->getFilename()) === 1,
            ])->all();
        return $files;
    };

    $hero = $scan('Imagenes/Hero', 'Hero / Carrusel', 'Imagenes/Hero');
    $gallery = $scan('Imagenes/Gallery', 'Galería', 'Imagenes/Gallery');
    $otras = $scan('Imagenes', 'Otras imágenes', 'Imagenes');

    $settingsPath = storage_path('app/site-images.json');
    $siteImages = file_exists($settingsPath) ? (json_decode(file_get_contents($settingsPath), true) ?: []) : [];
    $siteImages['palapa'] = $siteImages['palapa'] ?? '/Imagenes/Gallery/Palapa.jpeg';
    $siteImages['jardin'] = $siteImages['jardin'] ?? '/Imagenes/Hero/1.jpeg';
    $siteImages['juegos'] = $siteImages['juegos'] ?? '/Imagenes/Gallery/Juegos.jpeg';
    $siteImages['banos'] = $siteImages['banos'] ?? '/Imagenes/Hero/3.jpeg';
    $siteImages['cocina'] = $siteImages['cocina'] ?? '/Imagenes/Hero/4.jpeg';
    $siteImages['cancha'] = $siteImages['cancha'] ?? '/Imagenes/Gallery/Cancha.jpeg';
    $galleryCaptions = $siteImages['gallery_captions'] ?? [];

    return view('admin.imagenes', [
        'heroImages' => $hero,
        'galleryImages' => $gallery,
        'otherImages' => $otras,
        'siteImages' => $siteImages,
        'galleryCaptions' => $galleryCaptions,
    ]);
});

Route::post('/admin/imagenes/subir', function (Request $request) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }
    $data = $request->validate([
        'destino' => ['required', 'string', 'in:Imagenes/Hero,Imagenes/Gallery,Imagenes,__portada__'],
        'imagenes' => ['required', 'array'],
        'imagenes.*' => ['file', 'max:20480', 'mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/quicktime'],
        'caption' => ['nullable', 'string', 'max:120'],
        'portada_tipo' => ['nullable', 'string', 'in:palapa,jardin,juegos,banos,cocina,cancha'],
    ]);

    $destinoReal = $data['destino'] === '__portada__' ? 'Imagenes/Gallery' : $data['destino'];
    $caption = trim((string) ($data['caption'] ?? ''));
    $portadaTipo = $data['portada_tipo'] ?? null;

    if ($data['destino'] === 'Imagenes/Gallery' && $caption === '') {
        return back()->withErrors(['caption' => 'El pie de foto es obligatorio para galería.'])->withInput();
    }
    if ($data['destino'] === '__portada__' && !$portadaTipo) {
        return back()->withErrors(['portada_tipo' => 'Selecciona a qué portada va la imagen.'])->withInput();
    }

    $dir = public_path($destinoReal);
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $savedPaths = [];
    foreach ($request->file('imagenes', []) as $file) {
        $name = $file->getClientOriginalName();
        $base = pathinfo($name, PATHINFO_FILENAME);
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $safe = preg_replace('/[^A-Za-z0-9_-]+/', '-', $base);
        $safe = trim($safe, '-') ?: 'imagen';
        $final = $safe . '.' . $ext;
        $i = 1;
        while (file_exists($dir . DIRECTORY_SEPARATOR . $final)) {
            $final = $safe . '-' . $i . '.' . $ext;
            $i++;
        }
        $file->move($dir, $final);
        $savedPaths[] = trim($destinoReal, '/') . '/' . $final;
    }

    $settingsPath = storage_path('app/site-images.json');
    $settings = file_exists($settingsPath) ? (json_decode(file_get_contents($settingsPath), true) ?: []) : [];

    if ($caption !== '' && count($savedPaths) > 0) {
        $settings['gallery_captions'] = $settings['gallery_captions'] ?? [];
        foreach ($savedPaths as $p) {
            $settings['gallery_captions'][$p] = $caption;
        }
    }

    if ($portadaTipo && count($savedPaths) > 0) {
        $firstImage = null;
        foreach ($savedPaths as $p) {
            $ext = strtolower(pathinfo($p, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','webp','gif'], true)) { $firstImage = $p; break; }
        }
        if ($firstImage) {
            $settings[$portadaTipo] = '/' . ltrim($firstImage, '/');
        }
    }

    if (($caption !== '' && count($savedPaths) > 0) || ($portadaTipo && count($savedPaths) > 0)) {
        file_put_contents($settingsPath, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    return back()->with('status', 'Imagen(es) subida(s) correctamente.');
});

Route::post('/admin/imagenes/eliminar', function (Request $request) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }
    $data = $request->validate([
        'path' => ['required', 'string'],
    ]);

    $path = str_replace('\\', '/', $data['path']);
    if (! preg_match('#^Imagenes/(Hero|Gallery)?/?[A-Za-z0-9._-]+$#', $path) && ! preg_match('#^Imagenes/[A-Za-z0-9._-]+$#', $path)) {
        return back()->with('status', 'Ruta no válida.');
    }

    $full = public_path($path);
    $base = realpath(public_path('Imagenes'));
    $real = realpath($full);
    if ($real && $base && str_starts_with($real, $base) && is_file($real)) {
        unlink($real);
        $settingsPath = storage_path('app/site-images.json');
        if (file_exists($settingsPath)) {
            $settings = json_decode(file_get_contents($settingsPath), true) ?: [];
            $key = ltrim($path, '/');
            if (isset($settings['gallery_captions'][$key])) {
                unset($settings['gallery_captions'][$key]);
            }
            foreach (['palapa','jardin','juegos','banos','cocina','cancha'] as $k) {
                if (($settings[$k] ?? '') === '/' . $key) {
                    unset($settings[$k]);
                }
            }
            file_put_contents($settingsPath, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
        return back()->with('status', 'Imagen eliminada.');
    }

    return back()->with('status', 'No se encontró la imagen.');
});


Route::post('/admin/imagenes/portada', function (Request $request) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }
    $data = $request->validate([
        'tipo' => ['required', 'string', 'in:palapa,jardin,juegos,banos,cocina,cancha'],
        'path' => ['required', 'string'],
    ]);
    $path = str_replace('\\', '/', $data['path']);
    if (! preg_match('#^Imagenes/(Hero|Gallery)?/?[A-Za-z0-9._-]+$#', $path) && ! preg_match('#^Imagenes/[A-Za-z0-9._-]+$#', $path)) {
        return back()->with('status', 'Ruta no válida.');
    }
    $full = public_path($path);
    $base = realpath(public_path('Imagenes'));
    $real = realpath($full);
    if (! ($real && $base && str_starts_with($real, $base) && is_file($real))) {
        return back()->with('status', 'No se encontró la imagen.');
    }
    $settingsPath = storage_path('app/site-images.json');
    $settings = [];
    if (file_exists($settingsPath)) {
        $settings = json_decode(file_get_contents($settingsPath), true) ?: [];
    }
    $settings[$data['tipo']] = '/' . ltrim($path, '/');
    file_put_contents($settingsPath, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $labels = ['palapa' => 'Palapa', 'jardin' => 'Jardín', 'juegos' => 'Zona de juegos', 'banos' => 'Baños', 'cocina' => 'Cocina', 'cancha' => 'Cancha'];
    return back()->with('status', 'Portada de ' . ($labels[$data['tipo']] ?? $data['tipo']) . ' actualizada.');
});

Route::post('/admin/imagenes/caption', function (Request $request) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }
    $data = $request->validate([
        'path' => ['required', 'string'],
        'caption' => ['nullable', 'string', 'max:120'],
    ]);
    $path = str_replace('\\', '/', $data['path']);
    if (! preg_match('#^Imagenes/(Hero|Gallery)?/?[A-Za-z0-9._\-]+$#', $path) && ! preg_match('#^Imagenes/[A-Za-z0-9._\-]+$#', $path)) {
        return back()->with('status', 'Ruta no válida.');
    }
    $full = public_path($path);
    $base = realpath(public_path('Imagenes'));
    $real = realpath($full);
    if (! ($real && $base && str_starts_with($real, $base) && is_file($real))) {
        return back()->with('status', 'No se encontró la imagen.');
    }
    $settingsPath = storage_path('app/site-images.json');
    $settings = file_exists($settingsPath) ? (json_decode(file_get_contents($settingsPath), true) ?: []) : [];
    $settings['gallery_captions'] = $settings['gallery_captions'] ?? [];
    $caption = trim((string) ($data['caption'] ?? ''));
    $key = ltrim($path, '/');
    if ($caption === '') {
        unset($settings['gallery_captions'][$key]);
    } else {
        $settings['gallery_captions'][$key] = $caption;
    }
    file_put_contents($settingsPath, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return back()->with('status', 'Pie de foto actualizado.');
});
Route::post('/admin/imagenes/mover', function (Request $request) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }
    $data = $request->validate([
        'path' => ['required', 'string'],
        'destino' => ['required', 'string', 'in:Imagenes/Hero,Imagenes/Gallery'],
    ]);

    $path = str_replace('\\', '/', $data['path']);
    if (! preg_match('#^Imagenes/(Hero|Gallery)?/?[A-Za-z0-9._-]+$#', $path) && ! preg_match('#^Imagenes/[A-Za-z0-9._-]+$#', $path)) {
        return back()->with('status', 'Ruta no válida.');
    }

    $full = public_path($path);
    $base = realpath(public_path('Imagenes'));
    $real = realpath($full);
    if (! ($real && $base && str_starts_with($real, $base) && is_file($real))) {
        return back()->with('status', 'No se encontró la imagen.');
    }

    $destDir = public_path($data['destino']);
    if (! is_dir($destDir)) mkdir($destDir, 0755, true);
    $name = basename($real);
    $target = $destDir . DIRECTORY_SEPARATOR . $name;
    if (realpath(dirname($target)) === realpath(dirname($real))) {
        return back()->with('status', 'La imagen ya está en esa sección.');
    }
    $baseName = pathinfo($name, PATHINFO_FILENAME);
    $ext = pathinfo($name, PATHINFO_EXTENSION);
    $final = $name;
    $i = 1;
    while (file_exists($destDir . DIRECTORY_SEPARATOR . $final)) {
        $final = $baseName . '-' . $i . '.' . $ext;
        $i++;
    }
    copy($real, $destDir . DIRECTORY_SEPARATOR . $final);

    return back()->with('status', 'Imagen copiada a ' . $data['destino'] . '.');
});

Route::post('/admin/reservas/manual', function (Request $request) use ($parseFechaEs) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }

    $data = $request->validate([
        'nombre' => ['required', 'string', 'max:120'],
        'correo' => ['required', 'email', 'max:120'],
        'fecha' => ['required', 'date_format:Y-m-d'],
        'invitados' => ['required', 'string', 'max:20'],
        'telefono' => ['nullable', 'string', 'max:40'],
        'notas' => ['nullable', 'string', 'max:2000'],
        'tiempo_extra' => ['nullable', 'string', 'max:60'],
        'extras' => ['nullable', 'array'],
        'extras.*' => ['string', 'max:60'],
    ]);

    $fechaCarbon = Carbon::createFromFormat('Y-m-d', $data['fecha']);
    $fechaTexto = ucfirst($fechaCarbon->locale('es')->translatedFormat('l d \\d\\e F \\d\\e Y'));

    if ($data['fecha'] < now()->toDateString()) {
        return back()->withErrors(['fecha' => 'No puedes registrar una fecha que ya pasó.'])->withInput();
    }
    if (\App\Models\BlockedDate::where('fecha', $data['fecha'])->exists()) {
        return back()->withErrors(['fecha' => 'Esa fecha ya está ocupada/bloqueada. Elige otra fecha.'])->withInput();
    }

    $extras = collect($data['extras'] ?? [])->filter()->implode(', ');

    $cotizacion = Cotizacion::create([
        'fecha_evento' => $fechaTexto,
        'fecha_evento_date' => $data['fecha'],
        'nombre' => $data['nombre'],
        'correo' => $data['correo'],
        'telefono' => $data['telefono'] ?: 'Registro directo',
        'invitados' => $data['invitados'],
        'tiempo_extra' => $data['tiempo_extra'] ?: 'Sin tiempo extra',
        'extras' => $extras ?: null,
        'notas' => $data['notas'] ?: 'Reserva registrada directamente desde el panel de administrador.',
        'disponibilidad' => 'confirmada_manual',
        'estado' => 'confirmada',
    ]);

    try {
        $mailData = [
            'fecha' => $cotizacion->fecha_evento,
            'nombre' => $cotizacion->nombre,
            'correo' => $cotizacion->correo,
            'telefono' => $cotizacion->telefono,
            'invitados' => $cotizacion->invitados,
            'tiempo_extra' => $cotizacion->tiempo_extra,
            'extras' => $cotizacion->extras,
            'notas' => $cotizacion->notas,
        ];
        Mail::send('emails.cotizacion-confirmada', ['data' => $mailData], function ($message) use ($mailData) {
            $message->to($mailData['correo'], $mailData['nombre'])
                ->subject('¡Tu evento fue confirmado! - Rancho La Chula');
        });
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error('Error enviando correo de confirmacion manual', ['id' => $cotizacion->id, 'error' => $e->getMessage()]);
    }

    BlockedDate::updateOrCreate(
        ['fecha' => $data['fecha']],
        ['motivo' => $cotizacion->nombre . ' · ' . $cotizacion->invitados . ' inv.', 'cotizacion_id' => $cotizacion->id]
    );

    return back()->with('status', 'Reserva manual registrada y fecha bloqueada.');
});

Route::get('/admin/seguridad', function () {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }
    return redirect('/admin#seguridad');
});

Route::post('/admin/seguridad/usuarios', function (Request $request) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }
    $data = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:120', 'unique:admin_users,email'],
        'username' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:admin_users,username'],
        'role' => ['required', 'string', 'in:Propietario,Coordinador,Editor'],
        'password' => ['required', 'string', 'min:6', 'max:120'],
    ]);
    \App\Models\AdminUser::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'username' => $data['username'],
        'role' => $data['role'],
        'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
        'active' => true,
        'password_updated_at' => now(),
    ]);
    return back()->with('status', 'Administrador creado.');
});

Route::post('/admin/seguridad/usuarios/{adminUser}/password', function (Request $request, \App\Models\AdminUser $adminUser) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }
    $data = $request->validate([
        'password' => ['required', 'string', 'min:6', 'max:120', 'confirmed'],
    ]);
    $adminUser->update([
        'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
        'password_updated_at' => now(),
    ]);
    return back()->with('status', 'Contraseña actualizada.');
});

Route::post('/admin/seguridad/usuarios/{adminUser}/toggle', function (\App\Models\AdminUser $adminUser) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }
    if ($adminUser->role === 'Propietario' && $adminUser->active) {
        $otrosActivos = \App\Models\AdminUser::where('id', '!=', $adminUser->id)->where('active', true)->count();
        if ($otrosActivos === 0) {
            return back()->with('status', 'No puedes suspender al único administrador activo.');
        }
    }
    $adminUser->update(['active' => ! $adminUser->active]);
    return back()->with('status', $adminUser->active ? 'Administrador reactivado.' : 'Administrador suspendido.');
});

Route::post('/admin/seguridad/usuarios/{adminUser}/eliminar', function (\App\Models\AdminUser $adminUser) {
    if (! session('admin_logged_in')) {
        return redirect('/admin/login');
    }
    if ((int) session('admin_user_id') === (int) $adminUser->id) {
        return back()->with('status', 'No puedes eliminar tu propia cuenta.');
    }
    if ($adminUser->role === 'Propietario') {
        $otros = \App\Models\AdminUser::where('id', '!=', $adminUser->id)->where('role', 'Propietario')->count();
        if ($otros === 0) {
            return back()->with('status', 'No puedes eliminar al único propietario.');
        }
    }
    $adminUser->delete();
    return back()->with('status', 'Administrador eliminado.');
});
