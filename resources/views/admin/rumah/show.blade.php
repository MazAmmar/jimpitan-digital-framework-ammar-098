@extends('layouts.app')
@section('title', $rumah->kode)
@section('content')
<a href="{{ route('admin.rumah.index') }}" aria-label="Kembali ke daftar semua rumah"
   class="inline-flex min-h-14 items-center gap-3 mb-4 rounded-xl bg-teal-800 px-5 py-3 text-base font-bold text-white shadow-md transition-colors hover:bg-teal-900 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-teal-300 active:scale-[0.98] print:hidden">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/20" aria-hidden="true">
        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 12H5m7 7-7-7 7-7" />
        </svg>
    </span>
    <span>Kembali ke daftar rumah</span>
</a>
<div class="flex flex-wrap items-baseline justify-between gap-2 mt-1 mb-4">
    <h1 class="text-2xl font-bold">{{ $rumah->label }}</h1>
    <div class="text-lg">Kredit: <b class="{{ $rumah->kredit < 0 ? 'text-red-700' : '' }}">{{ $rumah->kredit }}</b></div>
</div>

<div class="grid md:grid-cols-3 gap-6 mb-6">
    <form method="POST" action="{{ route('admin.rumah.update', $rumah) }}" class="bg-white rounded-md p-4 md:col-span-2 space-y-3 print:hidden">
        @csrf @method('PUT')
        <label class="block text-sm">Nama kepala rumah
            <input name="nama" value="{{ old('nama', $rumah->nama) }}" required class="mt-1 w-full border rounded-md px-3 py-2">
        </label>
        <div class="grid grid-cols-2 gap-3">
            <label class="block text-sm">Alamat
                <input name="alamat" value="{{ old('alamat', $rumah->alamat) }}" class="mt-1 w-full border rounded-md px-3 py-2">
            </label>
            <label class="block text-sm">No. HP
                <input name="no_hp" value="{{ old('no_hp', $rumah->no_hp) }}" class="mt-1 w-full border rounded-md px-3 py-2">
            </label>
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $rumah->aktif))> Rumah aktif (ikut jimpitan)
        </label>
        <button class="bg-teal-800 hover:bg-teal-900 text-white rounded-md px-4 py-2 font-medium">Simpan</button>

    </form>

    <div class="bg-white rounded-md p-4 md:col-span-2 flex flex-wrap gap-6 text-sm print:hidden">
        <form method="POST" action="{{ route('admin.rumah.reset-pin', $rumah) }}" onsubmit="return confirm('Buat PIN baru untuk rumah ini? PIN lama tidak berlaku.')">
            @csrf <button class="text-teal-800 hover:underline">Buat PIN login baru</button>
        </form>
        <form method="POST" action="{{ route('admin.rumah.qr-baru', $rumah) }}" onsubmit="return confirm('Buat QR baru? Stiker QR lama tidak akan berlaku lagi.')">
            @csrf <button class="text-red-700 hover:underline">Buat ulang QR</button>
        </form>
    </div>

    <div class="bg-white rounded-md p-4 text-center md:row-start-1 md:col-start-3 md:row-span-2">
        <div id="qr" class="inline-block" data-token="{{ $rumah->qr_token }}"></div>
        <div class="mt-2 font-bold">{{ $rumah->kode }}</div>
        <div class="text-sm text-zinc-500">{{ $rumah->nama }}</div>
        <button type="button" onclick="window.print()" class="mt-3 text-sm border border-zinc-800 rounded-md px-3 py-1 print:hidden">Cetak</button>
    </div>
</div>

<h2 class="font-semibold mb-2 print:hidden">Riwayat kredit</h2>
<div class="bg-white rounded-md divide-y text-sm print:hidden">
    @forelse ($riwayat as $t)
        <div class="px-4 py-2 flex justify-between gap-3">
            <div>
                <div>{{ $t->teks_rumah }}</div>
                <div class="text-xs text-zinc-500">{{ \App\Support\Waktu::format($t->created_at) }} - rekap {{ $t->tanggal_rekap }}</div>
            </div>
            <div class="text-right whitespace-nowrap">
                <div class="font-medium {{ $t->kredit < 0 ? 'text-red-700' : 'text-emerald-700' }}">{{ $t->kredit > 0 ? '+' : '' }}{{ $t->kredit }}</div>
                <div class="text-xs text-zinc-500">saldo {{ $t->saldo_setelah }}</div>
            </div>
        </div>
    @empty
        <p class="p-4 text-zinc-500">Belum ada transaksi.</p>
    @endforelse
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const kotak = document.getElementById('qr');
    new QRCode(kotak, { text: 'JMP:' + kotak.dataset.token, width: 180, height: 180, correctLevel: QRCode.CorrectLevel.M });
</script>
@endpush
