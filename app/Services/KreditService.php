<?php

namespace App\Services;

use App\Models\Pemindahan;
use App\Models\Pengaturan;
use App\Models\Rumah;
use App\Models\Topup;
use App\Models\Transaksi;
use App\Models\User;
use App\Support\Waktu;
use DomainException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class KreditService
{
    public function __construct(private MidtransService $midtrans)
    {
    }

    public static function nilai(): int
    {
        return (int) config('jimpitan.nilai_kredit', 1000);
    }

    /* ------------------------------------------------------------------
     |  SCAN RONDA: kredit rumah berkurang, kredit admin bertambah
     * ----------------------------------------------------------------*/
    public function scan(Rumah $rumah, User $petugas): array
    {
        if (! $rumah->aktif) {
            return ['status' => 'nonaktif', 'rumah' => $rumah, 'pesan' => 'Rumah ini sudah dinonaktifkan.'];
        }

        $tanggal = Waktu::tanggalRekap();
        $nominal = max(1, (int) Pengaturan::ambil('nominal_jimpitan'));
        $kunci = "jimpitan:{$rumah->id}:{$tanggal}";

        try {
            $transaksi = DB::transaction(function () use ($rumah, $petugas, $tanggal, $nominal, $kunci) {
                $r = Rumah::whereKey($rumah->id)->lockForUpdate()->firstOrFail();

                if (Transaksi::where('kunci_unik', $kunci)->exists()) {
                    return null;
                }

                $r->kredit -= $nominal;
                $r->save();

                return Transaksi::create([
                    'rumah_id' => $r->id,
                    'jenis' => 'jimpitan',
                    'kredit' => -$nominal,
                    'kredit_admin' => $nominal,
                    'saldo_setelah' => $r->kredit,
                    'tanggal_rekap' => $tanggal,
                    'petugas_id' => $petugas->id,
                    'kunci_unik' => $kunci,
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            $transaksi = null;
        }

        $rumah->refresh();

        if (! $transaksi) {
            return ['status' => 'sudah', 'rumah' => $rumah, 'pesan' => 'Rumah ini sudah dipindai pada hari ronda ini.'];
        }

        return [
            'status' => 'berhasil',
            'rumah' => $rumah,
            'nominal' => $nominal,
            'minus' => $rumah->kredit < 0,
            'lewat_batas' => $rumah->kredit < (int) Pengaturan::ambil('batas_minus'),
            'pesan' => 'Jimpitan tercatat.',
        ];
    }

    /* ------------------------------------------------------------------
     |  TOP-UP LEWAT MIDTRANS
     * ----------------------------------------------------------------*/

    /** Top-up yang lewat batas waktu ditandai kadaluarsa. */
    public function kadaluarsakan(): void
    {
        Topup::where('status', 'menunggu')
            ->where('kadaluarsa_pada', '<', now())
            ->update(['status' => 'kadaluarsa']);
    }

    /** Membuat tagihan lokal lalu transaksi Snap di Midtrans. Mengembalikan top-up dengan redirect_url. */
    public function mulaiTopup(Rumah $rumah, int $nominal): Topup
    {
        $this->kadaluarsakan();

        if (Topup::where('rumah_id', $rumah->id)->where('status', 'menunggu')->exists()) {
            throw new DomainException('Masih ada top-up yang menunggu pembayaran. Lanjutkan pembayarannya atau batalkan dulu.');
        }

        $biaya = max(0, (int) Pengaturan::ambil('biaya_admin_topup'));
        $jam = max(1, (int) Pengaturan::ambil('topup_kadaluarsa_jam'));

        $topup = Topup::create([
            'rumah_id' => $rumah->id,
            'order_id' => 'JMP-' . $rumah->id . '-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(4)),
            'nominal' => $nominal,
            'biaya_admin' => $biaya,
            'total_bayar' => $nominal + $biaya,
            'kredit' => intdiv($nominal, self::nilai()),
            'status' => 'menunggu',
            'sumber' => 'midtrans',
            'kadaluarsa_pada' => now()->addHours($jam),
        ]);

        try {
            $snap = $this->midtrans->buatTransaksi($topup, $rumah, $jam);
            $topup->update(['snap_token' => $snap['token'], 'redirect_url' => $snap['redirect_url']]);
        } catch (DomainException $e) {
            $topup->delete();
            throw $e;
        } catch (Throwable $e) {
            $topup->delete();
            Log::error('Gagal menghubungi Midtrans', ['pesan' => $e->getMessage()]);
            throw new DomainException('Tidak bisa menghubungi Midtrans. Coba lagi sebentar lagi.');
        }

        return $topup;
    }

    /**
     * Menerapkan status dari Midtrans (notifikasi webhook ATAU hasil cek status) ke top-up.
     * Uang yang sudah settlement selalu dikreditkan, apa pun status lokalnya, kecuali sudah berhasil.
     */
    public function terapkanStatusMidtrans(Topup $topup, array $d): string
    {
        $topup = $topup->fresh() ?? $topup;

        $status = (string) ($d['transaction_status'] ?? '');
        $fraud = $d['fraud_status'] ?? null;
        $kodeOk = (string) ($d['status_code'] ?? '200') === '200';
        $jumlah = (int) round((float) ($d['gross_amount'] ?? 0));

        $info = array_filter([
            'midtrans_status' => $status ?: null,
            'metode' => $d['payment_type'] ?? null,
            'transaction_id' => $d['transaction_id'] ?? null,
        ], fn ($v) => $v !== null);

        // Sudah dikreditkan: abaikan notifikasi ganda/terlambat, tapi tandai refund & chargeback untuk admin.
        if ($topup->status === 'berhasil') {
            if (in_array($status, ['refund', 'partial_refund', 'chargeback', 'partial_chargeback'], true)) {
                $topup->update($info + ['catatan' => "Midtrans melaporkan status '$status'. Periksa dan tangani manual."]);
            }

            return 'sudah_diproses';
        }

        if ($jumlah !== $topup->total_bayar) {
            $topup->update(['catatan' => "Nominal dari Midtrans (Rp$jumlah) berbeda dari tagihan (Rp{$topup->total_bayar}). Periksa manual."]);

            return 'nominal_tidak_cocok';
        }

        $dibayar = $kodeOk
            && ($fraud === null || $fraud === 'accept')
            && in_array($status, ['settlement', 'capture'], true);

        if ($dibayar) {
            try {
                $this->selesaikanTopup($topup, 'midtrans', null, $info);

                return 'berhasil';
            } catch (RuntimeException) {
                return 'sudah_diproses';
            }
        }

        $baru = match ($status) {
            'expire' => 'kadaluarsa',
            'cancel' => 'dibatalkan',
            'deny', 'failure' => 'gagal',
            default => null,
        };

        $topup->update($info + ($baru ? ['status' => $baru] : []));

        return $status !== '' ? $status : 'tidak_dikenal';
    }

    /** Tombol "cek status": bertanya langsung ke Midtrans (berguna jika notifikasi terlambat/hilang). */
    public function cekStatus(Topup $topup): string
    {
        if (! $topup->order_id) {
            return 'bukan_midtrans';
        }

        $d = $this->midtrans->status($topup->order_id);

        return $d === null ? 'belum_dibayar' : $this->terapkanStatusMidtrans($topup, $d);
    }

    /** Membatalkan top-up. Jika ternyata sudah dibayar, justru dikreditkan. */
    public function batalkanTopup(Topup $topup): string
    {
        if ($topup->status !== 'menunggu') {
            return 'bukan_menunggu';
        }

        if ($topup->order_id) {
            try {
                if ($this->cekStatus($topup) === 'berhasil') {
                    return 'sudah_dibayar';
                }
                $this->midtrans->batalkan($topup->order_id);
            } catch (Throwable $e) {
                Log::warning('Pembatalan di Midtrans gagal', ['order_id' => $topup->order_id, 'pesan' => $e->getMessage()]);
            }
        }

        $topup->refresh();
        if ($topup->status === 'menunggu') {
            $topup->update(['status' => 'dibatalkan']);
        }

        return 'dibatalkan';
    }

    /** Kredit rumah bertambah. Kredit minus otomatis terlunasi lebih dulu (penjumlahan biasa). */
    public function selesaikanTopup(Topup $topup, string $sumber, ?User $oleh = null, array $info = []): Transaksi
    {
        return DB::transaction(function () use ($topup, $sumber, $oleh, $info) {
            $t = Topup::whereKey($topup->id)->lockForUpdate()->firstOrFail();

            if ($t->status === 'berhasil') {
                throw new RuntimeException('Top-up ini sudah diproses.');
            }

            $rumah = Rumah::whereKey($t->rumah_id)->lockForUpdate()->firstOrFail();
            $rumah->kredit += $t->kredit;
            $rumah->save();

            $t->update($info + [
                'status' => 'berhasil',
                'sumber' => $sumber,
                'dibayar_pada' => now(),
                'catatan' => null,
            ]);

            return Transaksi::create([
                'rumah_id' => $rumah->id,
                'jenis' => 'topup',
                'kredit' => $t->kredit,
                'biaya_admin' => $t->biaya_admin,
                'uang_masuk' => $sumber === 'midtrans' ? $t->total_bayar : 0,
                'uang_tunai' => $sumber === 'tunai' ? $t->total_bayar : 0,
                'saldo_setelah' => $rumah->kredit,
                'tanggal_rekap' => Waktu::tanggalRekap(),
                'petugas_id' => $oleh?->id,
                'topup_id' => $t->id,
                'keterangan' => $sumber === 'tunai' ? 'Tunai, dicatat admin' : 'Midtrans' . ($t->metode ? " ({$t->metode})" : ''),
            ]);
        });
    }

    /** Top-up tunai oleh admin: warga menyerahkan uang ke bendahara. 1 kredit = Rp1.000, tanpa biaya admin. */
    public function topupTunai(Rumah $rumah, int $kredit, User $oleh): Transaksi
    {
        if ($kredit < 1) {
            throw new DomainException('Jumlah kredit minimal 1.');
        }

        $uang = $kredit * self::nilai();

        $topup = Topup::create([
            'rumah_id' => $rumah->id,
            'nominal' => $uang,
            'biaya_admin' => 0,
            'total_bayar' => $uang,
            'kredit' => $kredit,
            'status' => 'menunggu',
            'sumber' => 'tunai',
            'kadaluarsa_pada' => now(),
        ]);

        return $this->selesaikanTopup($topup, 'tunai', $oleh);
    }

    public static function pesanStatus(string $hasil): string
    {
        return match ($hasil) {
            'berhasil' => 'Pembayaran diterima. Kredit sudah bertambah.',
            'sudah_diproses' => 'Top-up ini sudah selesai diproses.',
            'belum_dibayar' => 'Belum ada pembayaran terdeteksi. Pilih "Lanjutkan pembayaran", lalu selesaikan pembayarannya.',
            'pending' => 'Pembayaran sudah dibuat tetapi belum dibayar.',
            'expire' => 'Pembayaran kadaluarsa. Buat top-up baru.',
            'cancel' => 'Pembayaran dibatalkan.',
            'deny', 'failure' => 'Pembayaran ditolak atau gagal. Buat top-up baru.',
            'nominal_tidak_cocok' => 'Nominal dari Midtrans tidak sama dengan tagihan. Hubungi pengurus.',
            default => "Status terakhir dari Midtrans: $hasil.",
        };
    }

    /* ------------------------------------------------------------------
     |  PEMBATALAN JIMPITAN (membuat baris pembalik, tidak menghapus)
     * ----------------------------------------------------------------*/
    public function batalkanJimpitan(Transaksi $transaksi, User $oleh): Transaksi
    {
        return DB::transaction(function () use ($transaksi, $oleh) {
            $asal = Transaksi::whereKey($transaksi->id)->lockForUpdate()->firstOrFail();

            if ($asal->jenis !== 'jimpitan' || $asal->kunci_unik === null) {
                throw new DomainException('Transaksi ini tidak bisa dibatalkan.');
            }

            $rumah = Rumah::whereKey($asal->rumah_id)->lockForUpdate()->firstOrFail();
            $rumah->kredit -= $asal->kredit;   // kredit asal negatif, jadi bertambah kembali
            $rumah->save();

            $asal->update(['kunci_unik' => null]);

            return Transaksi::create([
                'rumah_id' => $rumah->id,
                'jenis' => 'pembatalan',
                'kredit' => -$asal->kredit,
                'kredit_admin' => -$asal->kredit_admin,
                'saldo_setelah' => $rumah->kredit,
                'tanggal_rekap' => $asal->tanggal_rekap,   // koreksi masuk ke rekap hari aslinya
                'petugas_id' => $oleh->id,
                'batal_dari_id' => $asal->id,
            ]);
        });
    }

    /* ------------------------------------------------------------------
     |  RINGKASAN KAS (pengecekan kecocokan uang)
     * ----------------------------------------------------------------*/
    public function ringkasanKas(): array
    {
        $nilai = self::nilai();
        $midtrans = (int) Transaksi::sum('uang_masuk');
        $tunai = (int) Transaksi::sum('uang_tunai');
        $kasDesa = (int) Pemindahan::where('jenis', 'kas_desa')->sum('nominal');
        $biayaGateway = (int) Pemindahan::where('jenis', 'biaya_gateway')->sum('nominal');
        $saldo = $midtrans + $tunai - $kasDesa - $biayaGateway;
        $positif = (int) Rumah::where('kredit', '>', 0)->sum('kredit');
        $minus = (int) Rumah::where('kredit', '<', 0)->sum('kredit');

        return [
            'midtrans' => $midtrans,                            // uang top-up lewat Midtrans (sebelum potongan biaya)
            'tunai' => $tunai,                                  // uang top-up tunai di tangan bendahara
            'kas_desa' => $kasDesa,
            'biaya_gateway' => $biayaGateway,
            'saldo' => $saldo,                                  // perkiraan total uang jimpitan (rekening + tunai)
            'milik_warga' => $positif * $nilai,                 // kredit warga yang belum terpakai
            'tunggakan' => -$minus * $nilai,                    // kredit minus (belum ada uangnya)
            'dapat_dipindah' => $saldo - $positif * $nilai,     // bagian yang sudah jadi hak kas desa
            'kredit_admin' => (int) Transaksi::sum('kredit_admin'),
            'biaya_admin' => (int) Transaksi::sum('biaya_admin'),
        ];
    }
}
