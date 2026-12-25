@extends('layouts.app')
@section('title', 'Kas')
@section('content')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp
<h1 class="text-2xl font-bold mb-4">Kas dan pengecekan kecocokan</h1>

<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
    <div class="bg-white rounded-md border-l-4 border-teal-700 p-4"><div class="text-sm text-zinc-500">Top-up lewat Midtrans</div><div class="text-xl font-bold">{{ $rp($kas['midtrans']) }}</div></div>
    <div class="bg-white rounded-md border-l-4 border-teal-700 p-4"><div class="text-sm text-zinc-500">Top-up tunai (di bendahara)</div><div class="text-xl font-bold">{{ $rp($kas['tunai']) }}</div></div>
    <div class="bg-white rounded-md border-l-4 border-teal-700 p-4"><div class="text-sm text-zinc-500">Perkiraan total uang jimpitan</div><div class="text-xl font-bold">{{ $rp($kas['saldo']) }}</div></div>
    <div class="bg-white rounded-md border-l-4 border-amber-500 p-4"><div class="text-sm text-zinc-500">Dapat dipindahkan ke kas desa</div><div class="text-xl font-bold">{{ $rp($kas['dapat_dipindah']) }}</div></div>
</div>

<div class="bg-white rounded-md p-4 mb-6 text-sm space-y-1">
    <div class="flex justify-between"><span>Milik warga (kredit positif yang belum terpakai)</span><b>{{ $rp($kas['milik_warga']) }}</b></div>
    <div class="flex justify-between"><span>Tunggakan warga (kredit minus, uangnya belum masuk)</span><b class="text-red-700">{{ $rp($kas['tunggakan']) }}</b></div>
    <div class="flex justify-between"><span>Sudah dipindah ke kas desa</span><b>{{ $rp($kas['kas_desa']) }}</b></div>
    <div class="flex justify-between"><span>Potongan biaya Midtrans yang sudah dicatat</span><b>{{ $rp($kas['biaya_gateway']) }}</b></div>
    <div class="flex justify-between"><span>Total kredit admin sepanjang waktu</span><b>{{ $kas['kredit_admin'] }} kredit</b></div>
    <div class="flex justify-between"><span>Total biaya admin top-up</span><b>{{ $rp($kas['biaya_admin']) }}</b></div>
    <p class="text-xs text-zinc-500 pt-2">Uang lewat Midtrans masuk ke rekening setelah settlement dan dipotong biaya Midtrans. Catat potongan itu (lihat laporan settlement di dashboard Midtrans) di formulir bawah supaya angka ini tetap cocok. Dapat dipindahkan = perkiraan total uang dikurangi kredit warga yang belum terpakai.</p>
</div>

<form method="GET" class="bg-white rounded-md p-4 mb-6 flex flex-wrap items-end gap-3">
    <label class="text-sm">Cek dengan uang sebenarnya: saldo rekening + uang tunai (Rp)
        <input name="saldo_asli" value="{{ $saldoAsli }}" inputmode="numeric" class="mt-1 block border rounded-md px-3 py-2">
    </label>
    <button class="bg-zinc-800 text-white rounded-md px-4 py-2">Bandingkan</button>
    @if ($saldoAsli !== null)
        @php $selisih = $saldoAsli - $kas['saldo']; @endphp
        <div class="text-sm {{ $selisih === 0 ? 'text-emerald-700' : 'text-red-700' }}">
            @if ($selisih === 0) Cocok. Uang sebenarnya sama dengan catatan aplikasi.
            @else Selisih {{ $selisih > 0 ? '+' : '-' }}{{ $rp(abs($selisih)) }} ({{ $selisih > 0 ? 'uang sebenarnya lebih besar' : 'uang sebenarnya lebih kecil' }}). Periksa potongan Midtrans yang belum dicatat, settlement yang belum masuk, atau pemindahan yang belum dicatat.
            @endif
        </div>
    @endif
</form>

<h2 class="font-semibold mb-2">Catat pemindahan atau potongan</h2>
<form method="POST" action="{{ route('admin.kas.store') }}" class="bg-white rounded-md p-4 mb-4 grid sm:grid-cols-5 gap-3 items-end">
    @csrf
    <label class="text-sm">Jenis
        <select name="jenis" class="mt-1 w-full border rounded-md px-3 py-2 bg-white">
            <option value="kas_desa">Pindah ke kas desa</option>
            <option value="biaya_gateway">Potongan biaya Midtrans</option>
        </select>
    </label>
    <label class="text-sm">Tanggal
        <input type="date" name="tanggal" value="{{ now()->timezone(config('jimpitan.zona_waktu'))->toDateString() }}" required class="mt-1 w-full border rounded-md px-3 py-2">
    </label>
    <label class="text-sm">Nominal (Rp)
        <input type="number" name="nominal" min="1" required class="mt-1 w-full border rounded-md px-3 py-2">
    </label>
    <label class="text-sm">Catatan
        <input name="catatan" placeholder="Rekap 1-7 Des 2026" class="mt-1 w-full border rounded-md px-3 py-2">
    </label>
    <button class="bg-teal-800 hover:bg-teal-900 text-white rounded-md py-2 font-medium">Catat</button>
    <p class="sm:col-span-5 text-xs text-zinc-500">Transfer ke kas desa dilakukan bendahara lewat m-banking. Di sini hanya dicatat supaya angka aplikasi tetap cocok.</p>
</form>

<div class="bg-white rounded-md divide-y text-sm">
    @forelse ($pemindahan as $p)
        <div class="px-4 py-2 flex flex-wrap items-center justify-between gap-2">
            <span>{{ \App\Support\Waktu::tanggal($p->tanggal) }} - {{ $p->jenis === 'biaya_gateway' ? 'Potongan Midtrans' : 'Ke kas desa' }}{{ $p->catatan ? ' - ' . $p->catatan : '' }}</span>
            <span class="flex items-center gap-4"><b>{{ $rp($p->nominal) }}</b>
                <form method="POST" action="{{ route('admin.kas.destroy', $p) }}" onsubmit="return confirm('Hapus catatan ini?')">@csrf @method('DELETE')<button class="text-red-700 hover:underline">Hapus</button></form></span>
        </div>
    @empty
        <p class="p-4 text-zinc-500">Belum ada catatan.</p>
    @endforelse
</div>
@endsection
