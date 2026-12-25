@extends('layouts.app')
@section('title', 'Rekap ' . $tanggal)
@section('content')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp
<a href="{{ route('admin.rekap', ['bulan' => substr($tanggal, 0, 7)]) }}"
   aria-label="Kembali ke rekap bulanan"
   class="inline-flex min-h-14 items-center gap-3 mb-4 rounded-xl bg-teal-800 px-5 py-3 text-base font-bold text-white shadow-md transition-colors hover:bg-teal-900 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-teal-300 active:scale-[0.98] print:hidden">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/20" aria-hidden="true">
        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 12H5m7 7-7-7 7-7" />
        </svg>
    </span>
    <span>Kembali ke rekap bulanan</span>
</a>
<h1 class="text-2xl font-bold mt-1 mb-4">{{ \App\Support\Waktu::tanggal($tanggal) }}</h1>

<div class="grid sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-md border-l-4 border-teal-700 p-4"><div class="text-sm text-zinc-500">Kredit admin hari ini</div><div class="text-2xl font-bold">{{ $transaksi->sum('kredit_admin') }}</div></div>
    <div class="bg-white rounded-md border-l-4 border-teal-700 p-4"><div class="text-sm text-zinc-500">Biaya admin hari ini</div><div class="text-2xl font-bold">{{ $rp($transaksi->sum('biaya_admin')) }}</div></div>
    <div class="bg-white rounded-md border-l-4 border-amber-500 p-4"><div class="text-sm text-zinc-500">Belum dipindai</div><div class="text-2xl font-bold">{{ $belum->count() }} rumah</div></div>
</div>

<h2 class="font-semibold mb-2">Riwayat akun administrator</h2>
<div class="bg-white rounded-md divide-y text-sm mb-6">
    @forelse ($transaksi as $t)
        <div class="px-4 py-2 flex flex-wrap items-center justify-between gap-2">
            <div>
                <div>{{ $t->teks_admin }}</div>
                <div class="text-xs text-zinc-500">{{ \App\Support\Waktu::format($t->created_at, 'H:i') }}{{ $t->petugas ? ' - ' . $t->petugas->name : '' }}</div>
            </div>
            <div class="flex items-center gap-4">
                @if ($t->kredit_admin !== 0)<span class="font-medium {{ $t->kredit_admin < 0 ? 'text-red-700' : 'text-emerald-700' }}">{{ $t->kredit_admin > 0 ? '+' : '' }}{{ $t->kredit_admin }} kredit</span>@endif
                @if ($t->biaya_admin > 0)<span class="font-medium text-emerald-700">+{{ $rp($t->biaya_admin) }}</span>@endif
                @if ($t->aktif)
                    <form method="POST" action="{{ route('admin.transaksi.batalkan', $t) }}" onsubmit="return confirm('Batalkan jimpitan {{ $t->rumah->kode }}? Kredit rumah dikembalikan.')">
                        @csrf<button class="text-red-700 hover:underline">Batalkan</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p class="p-4 text-zinc-500">Belum ada transaksi pada tanggal rekap ini.</p>
    @endforelse
</div>

<h2 class="font-semibold mb-2">Belum dipindai ({{ $belum->count() }})</h2>
<div class="bg-white rounded-md divide-y text-sm">
    @forelse ($belum as $r)
        <div class="px-4 py-2 flex justify-between"><span><b>{{ $r->kode }}</b> {{ $r->nama }}</span><span class="{{ $r->kredit < 0 ? 'text-red-700' : 'text-zinc-500' }}">{{ $r->kredit }} kredit</span></div>
    @empty
        <p class="p-4 text-zinc-500">Semua rumah aktif sudah dipindai.</p>
    @endforelse
</div>
@endsection
