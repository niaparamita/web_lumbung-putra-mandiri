<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Login Admin | PT. Lumbung Putra Mandiri</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=2">
</head>
<body class="login-page">
@include('partials.icons')
<form method="POST" action="{{ route('admin.login.submit') }}" class="login-card" novalidate>
    @csrf
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Logo" width="42" height="42"><span><b>LUMBUNG PUTRA MANDIRI</b><small>ADMIN</small></span></a>
    <h1>Masuk Admin</h1>
    <p class="muted small">Khusus pengelola website.</p>
    @if ($errors->any())
        <div class="alert error" role="alert" style="margin:16px 0 0"><svg class="ic"><use href="#i-alert"/></svg><span>{{ $errors->first() }} Periksa kembali lalu coba lagi.</span></div>
    @endif
    <label for="email">Email
        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" placeholder="nama@email.com" required autofocus @class(['is-invalid' => $errors->has('email')])>
    </label>
    <label for="password">Password
        <input id="password" type="password" name="password" autocomplete="current-password" required>
    </label>
    <label class="inline" style="margin:16px 0"><input type="checkbox" name="remember"> Ingat saya</label>
    <button type="submit" class="btn primary block">Masuk</button>
    <a href="{{ route('home') }}" class="back">&larr; Kembali ke website</a>
</form>
</body>
</html>
