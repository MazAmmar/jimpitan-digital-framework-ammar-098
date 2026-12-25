@extends('layouts.app')
@section('title', 'Scan ronda')
@section('content')
<div class="max-w-md mx-auto">
    <div class="flex items-baseline justify-between mb-3">
        <h1 class="text-xl font-bold">Scan jimpitan</h1>
        <div class="text-sm text-zinc-600">
            <span id="jumlah" class="font-bold text-lg">{{ $sudah->count() }}</span> dari {{ $totalAktif }} rumah
        </div>
    </div>
    <p class="text-xs text-zinc-500 mb-3">Rekap: {{ \App\Support\Waktu::tanggal($tanggal) }}</p>

    <div class="bg-white rounded-lg p-3 mb-3">
        <div id="reader" class="w-full overflow-hidden rounded-md bg-zinc-900 min-h-[220px]"></div>
        <div class="flex gap-2 mt-3">
            <button id="btn-mulai" type="button" class="flex-1 bg-teal-800 text-white rounded-md py-3 font-medium">Mulai kamera</button>
            <button id="btn-henti" type="button" class="hidden flex-1 border border-zinc-400 rounded-md py-3">Matikan kamera</button>
        </div>
        <p id="info-kamera" class="text-xs text-zinc-500 mt-2"></p>
    </div>

    <div id="hasil" class="hidden rounded-lg p-4 mb-3 text-center">
        <div id="hasil-judul" class="text-2xl font-bold"></div>
        <div id="hasil-rumah" class="mt-1 text-lg"></div>
        <div id="hasil-kredit" class="mt-1"></div>
        <div id="hasil-catatan" class="mt-2 text-sm"></div>
    </div>

    <div class="bg-white rounded-lg mb-3">
        <h2 class="px-3 pt-3 font-semibold text-sm">Sudah dipindai</h2>
        <ul id="daftar" class="divide-y text-sm">
            @foreach ($sudah->take(15) as $s)
                <li class="px-3 py-2 flex justify-between"><span><b>{{ $s->rumah->kode }}</b> {{ $s->rumah->nama }}</span>
                    <span class="text-zinc-500">{{ \App\Support\Waktu::format($s->created_at, 'H:i') }}</span></li>
            @endforeach
        </ul>
    </div>

    <details class="bg-white rounded-lg">
        <summary class="px-3 py-3 font-semibold text-sm cursor-pointer">Belum dipindai ({{ $belum->count() }})</summary>
        <ul class="divide-y text-sm">
            @foreach ($belum as $b)
                <li class="px-3 py-2"><b>{{ $b->kode }}</b> {{ $b->nama }}</li>
            @endforeach
        </ul>
    </details>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const csrf = document.querySelector('meta[name="csrf-token"]').content;
const urlScan = @json(route('scan.store'));
const el = id => document.getElementById(id);
const gaya = {
    berhasil: 'bg-emerald-600 text-white',
    minus: 'bg-amber-400 text-zinc-900',
    sudah: 'bg-sky-600 text-white',
    gagal: 'bg-red-600 text-white',
};
let sibuk = false;
let scanner = null;

function bunyi(ok) {
    try {
        const c = new (window.AudioContext || window.webkitAudioContext)();
        const o = c.createOscillator(), g = c.createGain();
        o.connect(g); g.connect(c.destination);
        o.frequency.value = ok ? 880 : 300; g.gain.value = 0.1;
        o.start(); o.stop(c.currentTime + 0.15);
    } catch (e) {}
}

function tambahDaftar(d) {
    const li = document.createElement('li');
    li.className = 'px-3 py-2 flex justify-between';
    const kiri = document.createElement('span');
    const b = document.createElement('b'); b.textContent = d.kode;
    kiri.append(b, ' ' + d.nama);
    const kanan = document.createElement('span');
    kanan.className = 'text-zinc-500'; kanan.textContent = d.waktu;
    li.append(kiri, kanan);
    el('daftar').prepend(li);
}

function tampil(d) {
    let kunci = 'gagal', judul = d.pesan || 'Terjadi kesalahan.';
    if (d.status === 'berhasil') { kunci = d.minus ? 'minus' : 'berhasil'; judul = d.minus ? 'Tercatat, kredit minus' : 'Berhasil'; }
    else if (d.status === 'sudah') { kunci = 'sudah'; judul = 'Sudah dipindai'; }

    el('hasil').className = 'rounded-lg p-4 mb-3 text-center ' + gaya[kunci];
    el('hasil-judul').textContent = judul;
    el('hasil-rumah').textContent = d.kode ? d.kode + ' - ' + d.nama : '';
    el('hasil-kredit').textContent = (d.kredit !== undefined) ? 'Sisa kredit: ' + d.kredit : '';
    el('hasil-catatan').textContent = d.lewat_batas ? 'Kredit sudah melewati batas minus. Ingatkan warga untuk top-up.' : (d.status === 'sudah' ? d.pesan : '');

    if (d.status === 'berhasil') { el('jumlah').textContent = d.jumlah; tambahDaftar(d); }
    if (navigator.vibrate) navigator.vibrate(d.status === 'berhasil' ? 120 : [80, 60, 80]);
    bunyi(d.status === 'berhasil');
}

async function kirim(payload) {
    if (sibuk) return;
    sibuk = true;
    try {
        const res = await fetch(urlScan, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify(payload),
        });
        if (res.status === 419) throw new Error('Sesi habis. Muat ulang halaman lalu masuk lagi.');
        if (!res.ok) throw new Error('Server menolak permintaan (' + res.status + ').');
        tampil(await res.json());
    } catch (e) {
        tampil({ status: 'galat', pesan: e.message || 'Tidak bisa terhubung ke server.' });
    }
    setTimeout(() => { sibuk = false; }, 2200);
}

function saatTerbaca(teks) {
    if (sibuk) return;
    if (!teks.startsWith('JMP:')) {
        sibuk = true;
        tampil({ status: 'tidak_dikenal', pesan: 'Ini bukan QR jimpitan.' });
        setTimeout(() => { sibuk = false; }, 2200);
        return;
    }
    kirim({ token: teks.slice(4) });
}

el('btn-mulai').addEventListener('click', async () => {
    try {
        scanner = scanner || new Html5Qrcode('reader');
        await scanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: { width: 240, height: 240 } }, saatTerbaca, () => {});
        el('btn-mulai').classList.add('hidden');
        el('btn-henti').classList.remove('hidden');
        el('info-kamera').textContent = '';
    } catch (e) {
        el('info-kamera').textContent = 'Kamera tidak bisa dibuka. Pastikan izin kamera diberikan dan alamat web memakai HTTPS (atau localhost). Silakan periksa izin kamera atau gunakan perangkat dengan kamera yang aktif.';
    }
});

el('btn-henti').addEventListener('click', async () => {
    if (scanner) { await scanner.stop(); }
    el('btn-henti').classList.add('hidden');
    el('btn-mulai').classList.remove('hidden');
});

</script>
@endpush
