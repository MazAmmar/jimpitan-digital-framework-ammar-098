@extends('layouts.app')
@section('title', 'Saldo saya')
@section('content')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp
<div class="senior-page">
    <section aria-label="Informasi saldo">
        <div class="senior-welcome">{{ $rumah->label }}</div>
        <div class="senior-balance mt-2">
            <div class="senior-balance-label">Saldo kredit Anda</div>
            <div class="senior-balance-value mt-2">{{ number_format($rumah->kredit, 0, ',', '.') }}</div>
            <p class="mt-3">
                @if ($rumah->kredit < 0)
                    Saldo Anda masih kurang {{ number_format(abs($rumah->kredit), 0, ',', '.') }} kredit. Silakan isi saldo untuk melunasinya.
                @else
                    1 kredit bernilai Rp1.000. Saldo ini digunakan untuk pembayaran jimpitan ronda.
                @endif
            </p>
        </div>
    </section>

    @if ($topupAktif)
        <section class="senior-card senior-pending">
            <span class="senior-status">Menunggu pembayaran</span>
            <h2 class="senior-section-title mt-3">Selesaikan pembayaran Anda</h2>
            <div class="text-3xl font-extrabold mt-2 text-zinc-900">{{ $rp($topupAktif->total_bayar) }}</div>
            <p class="senior-help mt-2">Tagihan top-up {{ $rp($topupAktif->nominal) }}{{ $topupAktif->biaya_admin > 0 ? ' ditambah biaya admin ' . $rp($topupAktif->biaya_admin) : '' }}.</p>
            <p class="mt-2">Saldo akan bertambah <b>{{ $topupAktif->kredit }} kredit</b> setelah pembayaran berhasil diterima.</p>
            <p class="senior-help mt-2">Batas pembayaran: {{ \App\Support\Waktu::format($topupAktif->kadaluarsa_pada, 'd/m/Y pukul H:i') }}{{ $topupAktif->midtrans_status ? ' · Status: ' . $topupAktif->midtrans_status : '' }}</p>

            <div class="mt-5 grid gap-3">
                @if ($topupAktif->redirect_url)
                    <a href="{{ $topupAktif->redirect_url }}" class="senior-primary-button inline-flex items-center justify-center">Buka halaman pembayaran</a>
                @endif
                <form method="POST" action="{{ route('warga.topup.cek', $topupAktif) }}">
                    @csrf
                    <button type="submit" class="senior-action-secondary w-full">Saya sudah membayar — periksa status</button>
                </form>
            </div>
            <form method="POST" action="{{ route('warga.topup.batal', $topupAktif) }}" class="mt-4" onsubmit="return confirm('Batalkan top-up ini?')">
                @csrf <button type="submit" class="text-red-700 font-semibold min-h-11">Batalkan transaksi ini</button>
            </form>
        </section>
    @else
        <form method="POST" action="{{ route('warga.topup') }}" class="senior-card space-y-4">
            @csrf
            <div>
                <h2 class="senior-section-title">Isi saldo kredit</h2>
                <p class="senior-help">Pilih jumlah yang tersedia atau masukkan nominal sendiri.</p>
            </div>
            <div class="senior-amount-options">
                @foreach ([20000, 30000, 50000, 100000] as $n)
                    @if ($n >= $minimum)
                        <button type="button" onclick="isi({{ $n }})" class="senior-amount-button">{{ $rp($n) }}</button>
                    @endif
                @endforeach
            </div>
            <label class="block font-semibold" for="nominal">
                Nominal isi saldo
                <span class="block senior-help font-normal">Minimal {{ $rp($minimum) }} dan kelipatan Rp1.000.</span>
                <input id="nominal" type="number" name="nominal" value="{{ old('nominal') }}" step="1000" min="{{ $minimum }}" required inputmode="numeric" class="mt-2" placeholder="Contoh: 50000" oninput="hitung()">
            </label>
            <div id="prediksi" class="rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-base text-emerald-950" aria-live="polite">
                Masukkan nominal untuk melihat perkiraan saldo setelah isi ulang.
            </div>
            <button type="submit" class="senior-primary-button">Lanjut ke pembayaran</button>
            <p class="senior-help">Setelah menekan tombol, Anda akan diarahkan ke halaman pembayaran. Pilih QRIS atau transfer bank sesuai kebutuhan.</p>
            @if ($biayaAdmin > 0)
                <p class="senior-help">Biaya admin sebesar {{ $rp($biayaAdmin) }} akan ditambahkan ke tagihan.</p>
            @endif
        </form>
        <script>
            const sekarang = {{ $rumah->kredit }};
            const biaya = {{ $biayaAdmin }};
            function isi(n) {
                document.getElementById('nominal').value = n;
                hitung();
                document.getElementById('nominal').focus();
            }
            function hitung() {
                const n = parseInt(document.getElementById('nominal').value || '0', 10);
                const p = document.getElementById('prediksi');
                if (!n || n < {{ (int) $minimum }}) {
                    p.textContent = 'Masukkan nominal minimal {{ $rp($minimum) }} untuk melihat perkiraan saldo.';
                    return;
                }
                const tambah = Math.floor(n / 1000);
                p.textContent = 'Total yang dibayar Rp' + (n + biaya).toLocaleString('id-ID') + '. Saldo bertambah ' + tambah.toLocaleString('id-ID') + ' kredit. Perkiraan saldo setelah isi ulang: ' + (sekarang + tambah).toLocaleString('id-ID') + ' kredit.'
                    + (sekarang < 0 ? ' Saldo kurang ' + Math.abs(sekarang) + ' kredit akan dilunasi terlebih dahulu.' : '');
            }
        </script>
    @endif

    <section class="senior-card !p-0 overflow-hidden">
        <div class="px-5 pt-5 pb-3">
            <h2 class="senior-section-title">Riwayat aktivitas</h2>
            <p class="senior-help">Catatan perubahan saldo kredit Anda.</p>
        </div>
        <div>
            @forelse ($riwayat as $t)
                <div class="senior-history-row flex justify-between">
                    <div class="min-w-0">
                        <div class="font-semibold">{{ $t->teks_rumah }}</div>
                        <div class="senior-help text-sm">{{ \App\Support\Waktu::format($t->created_at, 'd/m/Y pukul H:i') }}</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="{{ $t->kredit < 0 ? 'text-red-700' : 'text-emerald-700' }} font-bold text-lg">{{ $t->kredit > 0 ? '+' : '' }}{{ number_format($t->kredit, 0, ',', '.') }}</div>
                        <div class="senior-help text-sm">Saldo: {{ number_format($t->saldo_setelah, 0, ',', '.') }}</div>
                    </div>
                </div>
            @empty
                <p class="px-5 pb-5 senior-help">Belum ada aktivitas tercatat.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
