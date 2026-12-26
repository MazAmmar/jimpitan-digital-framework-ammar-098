<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#105447">
    <title>@yield('title', 'Jimpitan Digital') - Jimpitan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/ramah-warga.css') }}">
</head>
<body class="bg-zinc-100 text-zinc-800 min-h-screen antialiased">
@php
    $u = auth()->user();
    $menu = match ($u?->role) {
        'admin' => [['admin.dashboard', 'Ringkasan', 'admin.dashboard'], ['admin.rumah.index', 'Data rumah', 'admin.rumah*'], ['admin.topup', 'Top-up', 'admin.topup*'],
                    ['admin.rekap', 'Rekap', 'admin.rekap*'], ['admin.kas', 'Kas', 'admin.kas*'], ['admin.pengaturan', 'Pengaturan', 'admin.pengaturan*'], ['scan', 'Scan', 'scan']],
        'petugas' => [['scan', 'Scan ronda', 'scan']],
        default => [['warga.beranda', 'Saldo saya', 'warga.*']],
    };
    $menu[] = ['profile.edit', 'Profil', 'profile.*'];
    $beranda = match ($u?->role) {
        'admin' => 'admin.dashboard',
        'petugas' => 'scan',
        default => 'warga.beranda',
    };
@endphp
<header class="text-white print:hidden">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
        <a href="{{ route($beranda) }}" class="font-bold text-lg tracking-tight">Jimpitan Digital</a>

        <details class="jd-menu relative z-50">
            <summary aria-label="Buka menu navigasi"
                class="list-none cursor-pointer select-none flex items-center gap-2 rounded-xl border border-white/25 px-4 py-2.5 font-semibold hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white">
                <span class="text-xl leading-none" aria-hidden="true">☰</span>
                <span class="text-sm">Menu</span>
            </summary>

            <div class="jd-menu-panel absolute right-0 mt-2 w-72 max-w-[calc(100vw-2rem)] rounded-2xl border border-zinc-200 bg-white text-zinc-800 shadow-xl">
                <div class="border-b border-zinc-100 bg-zinc-50 px-4 py-3">
                    <p class="text-xs text-zinc-500">Masuk sebagai</p>
                    <p class="font-semibold truncate">{{ $u?->name }}</p>
                </div>

                <nav aria-label="Menu utama" class="jd-menu-nav p-2">
                    @foreach ($menu as [$rute, $label, $pola])
                        <a href="{{ route($rute) }}"
                           @if(request()->routeIs($pola)) aria-current="page" @endif
                           class="jd-menu-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium hover:bg-teal-50 hover:text-teal-900 {{ request()->routeIs($pola) ? 'bg-teal-50 text-teal-900' : 'text-zinc-700' }}">
                            <span class="jd-menu-icon" aria-hidden="true">
                                @switch($rute)
                                    @case('admin.dashboard') @case('warga.beranda') @case('admin.rumah.index')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
                                        @break
                                    @case('admin.topup')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" d="M3 9h18m-12 5h4"/></svg>
                                        @break
                                    @case('admin.rekap')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h17M8 15v-4m5 4V7m5 8v-6"/></svg>
                                        @break
                                    @case('admin.kas')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M7 6V4h10v2m-5 4v5m-2-2 2 2 2-2"/></svg>
                                        @break
                                    @case('profile.edit')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0 1 16 0"/></svg>
                                        @break
                                    @case('admin.pengaturan')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path stroke-linecap="round" d="M19 13.5a7 7 0 0 0 0-3l2-1.5-2-3.5-2.3 1a7 7 0 0 0-2.6-1.5L13.7 2h-3.4l-.4 3a7 7 0 0 0-2.6 1.5l-2.3-1L3 9l2 1.5a7 7 0 0 0 0 3L3 15l2 3.5 2.3-1a7 7 0 0 0 2.6 1.5l.4 3h3.4l.4-3a7 7 0 0 0 2.6-1.5l2.3 1 2-3.5z"/></svg>
                                        @break
                                    @default
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16v12H4zM8 7V5a4 4 0 0 1 8 0v2m-4 4v4m-2-2 2 2 2-2"/></svg>
                                @endswitch
                            </span>
                            <span class="jd-menu-label">{{ $label }}</span>
                            @if(request()->routeIs($pola))
                                <span class="ml-auto text-xs font-semibold">Aktif</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <div class="border-t border-zinc-100 p-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="jd-menu-link flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-semibold text-red-700 hover:bg-red-50">
                            <span class="jd-menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg></span>
                            <span class="jd-menu-label">Keluar / Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </details>
    </div>
</header>

<main class="max-w-5xl mx-auto px-4 py-6">
    @if (session('pin'))
        <div class="mb-4 rounded-md bg-amber-100 text-amber-900 px-4 py-3 text-sm" role="status">
            Akun login rumah: nama pengguna <b>{{ session('pin.kode') }}</b>, PIN <b class="text-base tracking-widest">{{ session('pin.pin') }}</b>.
            Catat dan sampaikan ke warga sekarang, PIN ini tidak ditampilkan lagi.
        </div>
    @endif
    @if (session('ok'))
        <div class="mb-4 rounded-md bg-teal-100 text-teal-900 px-4 py-3 text-base" role="status">{{ session('ok') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-100 text-red-900 px-4 py-3 text-base" role="alert">
            @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    @yield('content')
</main>
@stack('scripts')
    <script>
        document.addEventListener('click', (event) => {
            const menu = document.querySelector('.jd-menu');

            if (menu?.open && !menu.contains(event.target)) {
                menu.open = false;
            }
        });
    </script>
</body>
</html>
