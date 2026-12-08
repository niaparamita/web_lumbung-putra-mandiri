<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') | Admin LPM</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=2">
</head>
<body>
@include('partials.icons')
<div class="adm">
    <nav class="side" aria-label="Menu admin">
        <a class="brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('images/logo.png') }}" alt="" width="42" height="42"><span><b>LPM Admin</b><small>MONEY CHANGER</small></span></a>
        @foreach ([
            ['admin.dashboard', 'admin.dashboard', 'dash', 'Dashboard'],
            ['admin.currencies.index', 'admin.currencies.*', 'coins', 'Kurs & Mata Uang'],
            ['admin.services.index', 'admin.services.*', 'wallet', 'Layanan'],
            ['admin.settings.edit', 'admin.settings.*', 'gear', 'Konten Website'],
        ] as [$route, $pattern, $icon, $label])
            <a class="nav" href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif><svg class="ic"><use href="#i-{{ $icon }}"/></svg>{{ $label }}</a>
        @endforeach
        <a class="nav" href="{{ route('home') }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-external"/></svg>Lihat Website</a>
        <span class="sp"></span>
        <div class="who">
            <span><span class="muted" style="color:var(--navy1)">Masuk sebagai</span><b>{{ auth()->user()->name }}</b></span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"><svg class="ic"><use href="#i-out"/></svg>Keluar</button>
            </form>
        </div>
    </nav>
    <main class="main">
        <div class="atop">
            <div><p class="muted small" style="margin:0">@yield('eyebrow', 'Admin website')</p><h1>@yield('title')</h1></div>
            @yield('actions')
        </div>
        @if (session('success'))
            <div class="alert success" role="status"><svg class="ic"><use href="#i-check"/></svg><span>{{ session('success') }}</span></div>
        @endif
        @if ($errors->any())
            <div class="alert error" role="alert"><svg class="ic"><use href="#i-alert"/></svg>
                <div><strong>Periksa kembali isian:</strong>
                    <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            </div>
        @endif
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
