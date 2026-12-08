@php($s = \App\Models\Setting::allValues())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Money Changer Terpercaya') | {{ $s['company_name'] ?? 'PT. Lumbung Putra Mandiri' }}</title>
    <meta name="description" content="@yield('description', $s['tagline'] ?? '')">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=2">
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">LPM</span>
            <span class="brand-text">
                <strong>{{ $s['company_name'] ?? 'PT. LUMBUNG PUTRA MANDIRI' }}</strong>
                <small>Money Changer</small>
            </span>
        </a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Buka menu">
        <label for="nav-toggle" class="nav-burger"><span></span><span></span><span></span></label>
        <nav class="nav-links">
            @foreach ([
                'home' => 'Beranda', 'rates' => 'Kurs Mata Uang', 'services' => 'Layanan',
                'about' => 'Tentang Kami', 'contact' => 'Kontak',
            ] as $route => $label)
                <a href="{{ route($route) }}" @class(['active' => request()->routeIs($route)])>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h4>{{ $s['company_name'] ?? '' }}</h4>
            <p>{{ $s['tagline'] ?? '' }}</p>
        </div>
        <div>
            <h4>Kontak</h4>
            <p>{!! nl2br(e($s['address'] ?? '')) !!}</p>
            <p>Telp: {{ $s['phone'] ?? '' }}<br>Email: {{ $s['email'] ?? '' }}</p>
        </div>
        <div>
            <h4>Jam Operasional</h4>
            <p>{!! nl2br(e($s['hours'] ?? '')) !!}</p>
        </div>
    </div>
    <div class="container footer-bottom">
        &copy; {{ date('Y') }} {{ $s['company_name'] ?? '' }}. Seluruh hak cipta dilindungi.
    </div>
</footer>

@if (!empty($s['whatsapp']))
    <a class="wa-float" href="https://wa.me/{{ $s['whatsapp'] }}?text={{ urlencode('Halo, saya ingin bertanya tentang penukaran mata uang.') }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 0 0 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2Zm5.8 14.13c-.24.68-1.42 1.3-1.95 1.34-.5.05-.97.23-3.27-.68-2.77-1.09-4.52-3.92-4.66-4.1-.13-.18-1.11-1.48-1.11-2.82 0-1.34.7-2 .95-2.27.25-.27.54-.34.72-.34h.52c.17 0 .39-.06.61.46.23.54.77 1.88.84 2.02.07.14.11.3.02.48-.09.18-.14.3-.27.46-.14.16-.29.36-.41.48-.14.14-.28.28-.12.56.16.27.71 1.17 1.52 1.9 1.05.93 1.93 1.22 2.2 1.36.27.14.43.11.59-.07.16-.18.68-.79.86-1.07.18-.27.36-.23.61-.14.25.09 1.59.75 1.86.89.27.14.45.2.52.32.07.11.07.66-.17 1.33Z"/></svg>
    </a>
@endif
</body>
</html>
