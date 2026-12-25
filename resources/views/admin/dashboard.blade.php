@extends('layouts.app')
@section('title', 'Ringkasan')
@section('content')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp
<div class="flex flex-wrap items-baseline justify-between gap-2 mb-4">
    <h1 class="text-2xl font-bold">Ringkasan</h1>
    <a href="{{ route('admin.rekap.hari', $tanggal) }}" class="text-sm text-teal-800 hover:underline">Rekap {{ \App\Support\Waktu::tanggal($tanggal) }}</a>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-md border-l-4 border-teal-700 p-4">
        <div class="text-sm text-zinc-500">Kredit admin hari ini</div>
        <div class="text-2xl font-bold">{{ $kreditAdmin }}</div>
    </div>
    <div class="bg-white rounded-md border-l-4 border-teal-700 p-4">
        <div class="text-sm text-zinc-500">Biaya admin hari ini</div>
        <div class="text-2xl font-bold">{{ $rp($biayaAdmin) }}</div>
    </div>
    <div class="bg-white rounded-md border-l-4 border-teal-700 p-4">
        <div class="text-sm text-zinc-500">Rumah sudah dipindai</div>
        <div class="text-2xl font-bold">{{ $sudahIds->count() }} <span class="text-base font-normal text-zinc-500">dari {{ $totalAktif }}</span></div>
    </div>
    <div class="bg-white rounded-md border-l-4 border-red-600 p-4">
        <div class="text-sm text-zinc-500">Tunggakan ({{ $minus->count() }} rumah)</div>
        <div class="text-2xl font-bold">{{ $rp($kas['tunggakan']) }}</div>
    </div>
</div>

@if ($menunggu > 0 || $perluDicek > 0)
    <div class="mb-6 rounded-md bg-amber-100 text-amber-900 px-4 py-3 text-sm flex flex-wrap gap-x-6 gap-y-1">
        @if ($perluDicek > 0)<a href="{{ route('admin.topup') }}" class="underline">{{ $perluDicek }} top-up perlu diperiksa (refund atau nominal tidak cocok)</a>@endif
        @if ($menunggu > 0)<a href="{{ route('admin.topup') }}" class="underline">{{ $menunggu }} top-up menunggu pembayaran</a>@endif
    </div>
@endif

<div class="bg-white rounded-md p-4 mb-6 grid sm:grid-cols-3 gap-4 text-sm">
    <div><div class="text-zinc-500">Perkiraan total uang jimpitan</div><div class="text-xl font-bold">{{ $rp($kas['saldo']) }}</div></div>
    <div><div class="text-zinc-500">Milik warga (kredit belum terpakai)</div><div class="text-xl font-bold">{{ $rp($kas['milik_warga']) }}</div></div>
    <div><div class="text-zinc-500">Dapat dipindahkan ke kas desa</div><div class="text-xl font-bold">{{ $rp($kas['dapat_dipindah']) }}</div>
        <a href="{{ route('admin.kas') }}" class="text-teal-800 hover:underline">Buka halaman kas</a></div>
</div>

<div class="grid md:grid-cols-2 gap-6">
    <section>
        <h2 class="font-semibold mb-2">Belum dipindai hari ini ({{ $belum->count() }})</h2>
        <div class="bg-white rounded-md divide-y text-sm max-h-96 overflow-y-auto">
            @forelse ($belum as $r)
                <a href="{{ route('admin.rumah.show', $r) }}" class="px-4 py-2 flex justify-between hover:bg-zinc-50">
                    <span><b>{{ $r->kode }}</b> {{ $r->nama }}</span>
                    <span class="{{ $r->kredit < 0 ? 'text-red-700' : 'text-zinc-500' }}">{{ $r->kredit }} kredit</span>
                </a>
            @empty
                <p class="p-4 text-zinc-500">Semua rumah aktif sudah dipindai.</p>
            @endforelse
        </div>
    </section>
    <section>
        <h2 class="font-semibold mb-2">Kredit minus ({{ $minus->count() }})</h2>
        <div class="bg-white rounded-md divide-y text-sm max-h-96 overflow-y-auto">
            @forelse ($minus as $r)
                <a href="{{ route('admin.rumah.show', $r) }}" class="px-4 py-2 flex justify-between hover:bg-zinc-50">
                    <span><b>{{ $r->kode }}</b> {{ $r->nama }}</span>
                    <span class="text-red-700 font-medium">{{ $r->kredit }}</span>
                </a>
            @empty
                <p class="p-4 text-zinc-500">Tidak ada rumah dengan kredit minus.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
