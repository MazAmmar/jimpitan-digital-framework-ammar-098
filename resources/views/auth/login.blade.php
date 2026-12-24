<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#105447">
    <title>Masuk - Jimpitan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/ramah-warga.css') }}">
</head>
<body class="bg-teal-900 min-h-screen flex items-center justify-center p-4">
<form method="POST" action="{{ route('login') }}" class="senior-login bg-white space-y-5">
    @csrf
    <div class="text-center">
        <div class="mx-auto mb-4 flex items-center justify-center rounded-2xl w-16 h-16 bg-emerald-50 text-3xl" aria-hidden="true">🏡</div>
        <h1 class="senior-login-heading">Jimpitan Digital</h1>
        <p class="senior-login-subtitle mt-2">Selamat datang. Silakan masuk untuk melihat saldo atau mencatat ronda.</p>
    </div>

    @if ($errors->any())
        <div class="rounded-xl bg-red-50 text-red-900 px-4 py-3 text-base" role="alert">{{ $errors->first() }}</div>
    @endif

    <label class="block font-semibold" for="username">Nama pengguna
        <input id="username" name="username" value="{{ old('username') }}" required autofocus autocapitalize="none" autocomplete="username"
               class="mt-2" placeholder="Contoh: rt01-01">
    </label>
    <label class="block font-semibold" for="password">Kata sandi atau PIN
        <input id="password" type="password" name="password" required autocomplete="current-password" class="mt-2" placeholder="Masukkan kata sandi atau PIN">
    </label>
    <label class="flex items-center gap-3 font-medium"><input type="checkbox" name="remember"> Ingat saya di perangkat ini</label>
    <button type="submit" class="senior-primary-button">Masuk</button>
    <p class="text-center senior-help">Jika mengalami kesulitan masuk, silakan hubungi pengurus RT.</p>
</form>
</body>
</html>
