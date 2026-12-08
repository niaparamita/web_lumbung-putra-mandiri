@php
    use App\Models\Setting;
    $s = Setting::allValues();
    $company = $s['company_name'] ?? 'PT. LUMBUNG PUTRA MANDIRI';
    $waNumbers = Setting::whatsappNumbers();
    $waMain = $waNumbers[0] ?? null;
    $waText = urlencode('Halo '.$company.', saya ingin bertanya tentang kurs dan penukaran mata uang.');
    $nav = [
        'home' => 'Beranda', 'rates' => 'Kurs Mata Uang', 'services' => 'Layanan',
        'about' => 'Tentang Kami', 'location' => 'Lokasi', 'contact' => 'Kontak',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Authorized Money Changer di Sanur, Denpasar') | {{ $company }}</title>
    <meta name="description" content="@yield('description', ($s['tagline'] ?? '').' — '.($s['hero_subtitle'] ?? ''))">
    <meta name="theme-color" content="#1F2163">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=3">
</head>
<body>
@include('partials.icons')
<a class="skip" href="#main">Lewati ke konten</a>

<div class="topbar">
    <div class="wrap">
        <span><svg class="ic"><use href="#i-pin"/></svg>{{ str_replace("\n", ', ', $s['address'] ?? '') }}</span>
        <span class="hide-sm">
            @foreach ($waNumbers as $wa)
                <svg class="ic"><use href="#i-wa"/></svg><a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">{{ Setting::formatPhone($wa) }}</a>
            @endforeach
        </span>
    </div>
</div>

<header class="hd">
    <div class="wrap nav">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo {{ $company }}" width="48" height="48">
            <span><b>{{ $company }}</b><small>{{ $s['tagline'] ?? 'Money Changer' }}</small></span>
        </a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Buka atau tutup menu">
        <label for="nav-toggle" class="burger" aria-hidden="true">
            <svg class="ic i-menu"><use href="#i-menu"/></svg><svg class="ic i-close"><use href="#i-close"/></svg>
        </label>
        <nav class="links" aria-label="Menu utama">
            @foreach ($nav as $route => $label)
                <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            @if ($waMain)
                <a class="btn btn-wa" href="https://wa.me/{{ $waMain }}?text={{ $waText }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>Chat WhatsApp</a>
            @endif
        </nav>
        @if ($waMain)
            <a class="btn btn-wa" href="https://wa.me/{{ $waMain }}?text={{ $waText }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>Chat WhatsApp</a>
        @endif
    </div>
</header>

<main id="main" tabindex="-1">
    @yield('content')
</main>

<footer class="ft">
    <div class="wrap">
        <div class="cols">
            <div>
                <a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="" width="48" height="48"><span><b>{{ $company }}</b><small>{{ $s['tagline'] ?? '' }}</small></span></a>
                <p style="margin-top:14px">Jasa penukaran mata uang asing ke Rupiah dan sebaliknya. Profesional, aman, dan terpercaya.</p>
                @include('partials.license-badge', ['variant' => 'footer'])
            </div>
            <div>
                <h4>Navigasi</h4>
                <ul>
                    @foreach ($nav as $route => $label)
                        <li><a href="{{ route($route) }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4>Kontak</h4>
                <p>{!! nl2br(e($s['address'] ?? '')) !!}</p>
                @foreach ($waNumbers as $wa)
                    <p><a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp {{ Setting::formatPhone($wa) }}</a></p>
                @endforeach
                @if (filled($s['phone'] ?? null))<p>Telp. {{ $s['phone'] }}</p>@endif
                @if (filled($s['email'] ?? null))<p><a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></p>@endif
            </div>
            <div>
                <h4>Jam Operasional</h4>
                @foreach (\App\Support\BusinessHours::rows() as $row)
                    <p>{{ $row['label'] }}: {{ $row['hours'] ?? 'Tutup' }}</p>
                @endforeach
            </div>
        </div>
        <div class="bb">
            <span>&copy; {{ date('Y') }} {{ $company }}. Seluruh hak cipta dilindungi.</span>
            <span>lumbungputramandiri.com</span>
        </div>
    </div>
</footer>

@if ($waMain)
    <a class="waf" href="https://wa.me/{{ $waMain }}?text={{ $waText }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp"><svg class="ic"><use href="#i-wa"/></svg></a>
@endif
@stack('scripts')
</body>
</html>
