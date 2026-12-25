@extends('layouts.app')
@section('title', 'Top-up')
@section('content')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp
<h1 class="text-2xl font-bold mb-4">Top-up kredit</h1>

<section class="mb-6">
    <h2 class="font-semibold mb-2">Menunggu pembayaran ({{ $menunggu->count() }})</h2>
    <p class="text-sm text-zinc-600 mb-2">Status berubah otomatis begitu Midtrans mengirim notifikasi. Jika terasa terlambat, tombol "Cek status" bertanya langsung ke Midtrans.</p>
    <div class="bg-white rounded-md divide-y text-sm">
        @forelse ($menunggu as $t)
            <div class="px-4 py-2 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <b>{{ $t->rumah->kode }}</b> {{ $t->rumah->nama }} - <b>{{ $rp($t->total_bayar) }}</b>
                    <span class="text-zinc-500">(+{{ $t->kredit }} kredit{{ $t->biaya_admin > 0 ? ', biaya admin ' . $rp($t->biaya_admin) : '' }}),
                        sampai {{ \App\Support\Waktu::format($t->kadaluarsa_pada, 'd/m H:i') }}{{ $t->midtrans_status ? ' - ' . $t->midtrans_status : '' }}</span>
                    @if ($t->catatan)<div class="text-red-700">{{ $t->catatan }}</div>@endif
                </div>
                <div class="flex gap-3">
                    <form method="POST" action="{{ route('admin.topup.cek', $t) }}">@csrf<button class="text-teal-800 hover:underline">Cek status</button></form>
                    <form method="POST" action="{{ route('admin.topup.batal', $t) }}" onsubmit="return confirm('Batalkan top-up ini?')">@csrf<button class="text-red-700 hover:underline">Batalkan</button></form>
                </div>
            </div>
        @empty
            <p class="p-4 text-zinc-500">Tidak ada top-up yang menunggu.</p>
        @endforelse
    </div>
</section>

<section class="mb-6">
    <h2 class="font-semibold mb-2">Catat top-up tunai</h2>
    <form method="POST" action="{{ route('admin.topup.tunai') }}" class="bg-white rounded-md p-4 grid sm:grid-cols-3 gap-3 items-end">
        @csrf
        <label class="text-sm">Rumah
            <select name="rumah_id" required class="mt-1 w-full border rounded-md px-3 py-2 bg-white">
                <option value="">Pilih rumah</option>
                @foreach ($rumah as $r)<option value="{{ $r->id }}" @selected(old('rumah_id') == $r->id)>{{ $r->kode }} - {{ $r->nama }} ({{ $r->kredit }})</option>@endforeach
            </select>
        </label>
        <label class="text-sm">Jumlah kredit
            <input type="number" name="kredit" value="{{ old('kredit') }}" min="1" max="1000" required class="mt-1 w-full border rounded-md px-3 py-2">
        </label>
        <button class="bg-teal-800 hover:bg-teal-900 text-white rounded-md py-2 font-medium">Tambahkan kredit</button>
        <p class="sm:col-span-3 text-xs text-zinc-500">Untuk warga yang menyerahkan uang tunai ke bendahara. Uang yang diterima = jumlah kredit x Rp1.000, tanpa biaya admin, dan dicatat sebagai uang tunai (tidak masuk Midtrans).</p>
    </form>
</section>

<section>
    <h2 class="font-semibold mb-2">Riwayat top-up</h2>
    <div class="bg-white rounded-md divide-y text-sm">
        @forelse ($riwayat as $t)
            <div class="px-4 py-2 flex flex-wrap justify-between gap-3">
                <div>
                    <b>{{ $t->rumah->kode }}</b> {{ $t->rumah->nama }} - {{ $rp($t->total_bayar) }}
                    @if ($t->catatan)
                        <div class="text-red-700">{{ $t->catatan }}</div>
                    @endif
                </div>
                <div class="flex items-center gap-3 text-zinc-500">
                    <span>{{ $t->status }}{{ $t->sumber ? ' (' . $t->sumber . ($t->metode ? ', ' . $t->metode : '') . ')' : '' }}, {{ \App\Support\Waktu::format($t->updated_at, 'd/m H:i') }}</span>
                    @if ($t->catatan)
                        <form method="POST" action="{{ route('admin.topup.tutup-catatan', $t) }}">@csrf<button class="text-teal-800 hover:underline">Sudah ditangani</button></form>
                    @endif
                </div>
            </div>
        @empty
            <p class="p-4 text-zinc-500">Belum ada riwayat.</p>
        @endforelse
    </div>
</section>
@endsection
