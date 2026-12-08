<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Login Admin | PT. Lumbung Putra Mandiri</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=1">
</head>
<body class="login-page">
<form method="POST" action="{{ route('admin.login.submit') }}" class="login-card">
    @csrf
    <div class="logo dark">LPM <small>Admin</small></div>
    <h1>Masuk Admin</h1>
    @if ($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif
    <label>Email
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
    </label>
    <label>Password
        <input type="password" name="password" required>
    </label>
    <label class="inline"><input type="checkbox" name="remember"> Ingat saya</label>
    <button type="submit" class="btn primary block">Masuk</button>
    <a href="{{ route('home') }}" class="back">&larr; Kembali ke website</a>
</form>
</body>
</html>
