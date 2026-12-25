@extends('layouts.app')
@section('title', 'Pengaturan')
@section('content')
<h1 class="text-2xl font-bold mb-4">Pengaturan</h1>

<form method="POST" action="{{ route('admin.pengaturan.update') }}" class="bg-white rounded-md p-4 max-w-xl space-y-4">
    @csrf
    <label class="block text-sm">Nominal jimpitan per scan (kredit)
        <input type="number" name="nominal_jimpitan" value="{{ old('nominal_jimpitan', $nilai['nominal_jimpitan']) }}" min="1" required class="mt-1 w-full border rounded-md px-3 py-2">
        <span class="text-xs text-zinc-500">1 kredit = Rp1.000. Berlaku untuk scan berikutnya.</span>
    </label>
    <label class="block text-sm">Hari rekap berganti pada jam
        <input type="number" name="jam_ganti_hari" value="{{ old('jam_ganti_hari', $nilai['jam_ganti_hari']) }}" min="0" max="12" required class="mt-1 w-full border rounded-md px-3 py-2">
        <span class="text-xs text-zinc-500">Dengan angka 6, ronda yang berlangsung sampai pukul 05.59 masih masuk rekap hari sebelumnya, dan satu rumah hanya bisa dipindai sekali per rekap.</span>
    </label>
    <label class="block text-sm">Batas peringatan kredit minus
        <input type="number" name="batas_minus" value="{{ old('batas_minus', $nilai['batas_minus']) }}" max="0" required class="mt-1 w-full border rounded-md px-3 py-2">
        <span class="text-xs text-zinc-500">Scan tetap berhasil, tetapi petugas diberi peringatan jika kredit rumah di bawah angka ini.</span>
    </label>
    <label class="block text-sm">Top-up minimum (Rp, kelipatan 1.000)
        <input type="number" name="topup_minimum" value="{{ old('topup_minimum', $nilai['topup_minimum']) }}" min="1000" step="1000" required class="mt-1 w-full border rounded-md px-3 py-2">
    </label>
    <label class="block text-sm">Biaya admin per top-up (Rp)
        <input type="number" name="biaya_admin_topup" value="{{ old('biaya_admin_topup', $nilai['biaya_admin_topup']) }}" min="0" max="20000" required class="mt-1 w-full border rounded-md px-3 py-2">
        <span class="text-xs text-zinc-500">Ditambahkan ke tagihan warga dan masuk rekap biaya admin. Biaya yang dipotong Midtrans sendiri tidak otomatis ikut, jadi sesuaikan angkanya dengan tarif Midtrans yang Anda pakai.</span>
    </label>
    <label class="block text-sm">Top-up kadaluarsa setelah (jam)
        <input type="number" name="topup_kadaluarsa_jam" value="{{ old('topup_kadaluarsa_jam', $nilai['topup_kadaluarsa_jam']) }}" min="1" max="168" required class="mt-1 w-full border rounded-md px-3 py-2">
    </label>
    <button class="bg-teal-800 hover:bg-teal-900 text-white rounded-md px-4 py-2 font-medium">Simpan pengaturan</button>
</form>

<div class="bg-white rounded-md p-4 max-w-xl mt-6 text-sm space-y-2">
    <h2 class="font-semibold">Midtrans</h2>
    <p>Server key: <b class="{{ $midtransAktif ? 'text-emerald-700' : 'text-red-700' }}">{{ $midtransAktif ? 'sudah diatur di .env' : 'belum diatur (isi MIDTRANS_SERVER_KEY di .env)' }}</b></p>
    <p>Mode: <b>{{ $produksi ? 'Produksi (uang sungguhan)' : 'Sandbox (uji coba)' }}</b></p>
    <p>URL notifikasi pembayaran untuk dimasukkan di dashboard Midtrans:<br>
        <code class="bg-zinc-100 px-1 break-all">{{ route('webhook.midtrans') }}</code></p>
    <p class="text-zinc-500">Alamat ini harus bisa diakses dari internet (HTTPS). Panduan lengkap ada di berkas PETUNJUK.md.</p>
</div>
@endsection
