<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') | Admin LPM</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=1">
</head>
<body>
<div class="admin">
    <aside class="sidebar">
        <div class="logo">LPM <small>Admin</small></div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>📊 Dashboard</a>
            <a href="{{ route('admin.currencies.index') }}" @class(['active' => request()->routeIs('admin.currencies.*')])>💱 Kurs &amp; Mata Uang</a>
            <a href="{{ route('admin.services.index') }}" @class(['active' => request()->routeIs('admin.services.*')])>🧾 Layanan</a>
            <a href="{{ route('admin.settings.edit') }}" @class(['active' => request()->routeIs('admin.settings.*')])>📝 Konten Website</a>
            <a href="{{ route('home') }}" target="_blank">🌐 Lihat Website</a>
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}" class="logout">
            @csrf
            <span>{{ auth()->user()->name }}</span>
            <button type="submit">Keluar</button>
        </form>
    </aside>
    <main class="content">
        <h1>@yield('title')</h1>
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert error">
                <strong>Periksa kembali isian:</strong>
                <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
