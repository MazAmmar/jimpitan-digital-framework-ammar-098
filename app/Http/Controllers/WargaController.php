<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Topup;
use App\Models\Transaksi;
use App\Services\KreditService;
use DomainException;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    private function rumah(Request $request)
    {
        $rumah = $request->user()->rumah;
        abort_unless($rumah, 403, 'Akun ini tidak terhubung ke rumah.');

        return $rumah;
    }

    private function milikSaya(Request $request, Topup $topup): void
    {
        abort_unless($topup->rumah_id === $this->rumah($request)->id, 403);
    }

    public function beranda(Request $request, KreditService $kredit)
    {
        $rumah = $this->rumah($request);
        $kredit->kadaluarsakan();

        $topupAktif = Topup::where('rumah_id', $rumah->id)->where('status', 'menunggu')->first();
        $riwayat = Transaksi::where('rumah_id', $rumah->id)->latest('id')->limit(50)->get();
        $minimum = (int) Pengaturan::ambil('topup_minimum');
        $biayaAdmin = (int) Pengaturan::ambil('biaya_admin_topup');

        return view('warga.beranda', compact('rumah', 'topupAktif', 'riwayat', 'minimum', 'biayaAdmin'));
    }

    public function topup(Request $request, KreditService $kredit)
    {
        $rumah = $this->rumah($request);
        $min = (int) Pengaturan::ambil('topup_minimum');

        $data = $request->validate(
            ['nominal' => "required|integer|min:$min"],
            ['nominal.min' => 'Top-up minimal Rp' . number_format($min, 0, ',', '.') . '.']
        );

        if ($data['nominal'] % KreditService::nilai() !== 0) {
            return back()->withErrors(['nominal' => 'Nominal harus kelipatan Rp1.000.'])->withInput();
        }

        try {
            $topup = $kredit->mulaiTopup($rumah, (int) $data['nominal']);
        } catch (DomainException $e) {
            return back()->withErrors(['nominal' => $e->getMessage()])->withInput();
        }

        // Lanjut ke halaman pembayaran Midtrans (pilih transfer bank atau QRIS).
        return redirect()->away($topup->redirect_url);
    }

    public function cek(Request $request, Topup $topup, KreditService $kredit)
    {
        $this->milikSaya($request, $topup);

        try {
            $hasil = $kredit->cekStatus($topup);
        } catch (DomainException $e) {
            return back()->withErrors(['topup' => $e->getMessage()]);
        }

        return back()->with('ok', KreditService::pesanStatus($hasil));
    }

    public function batal(Request $request, Topup $topup, KreditService $kredit)
    {
        $this->milikSaya($request, $topup);

        $hasil = $kredit->batalkanTopup($topup);

        return back()->with('ok', $hasil === 'sudah_dibayar'
            ? 'Ternyata pembayaran sudah diterima, jadi kredit ditambahkan dan top-up tidak dibatalkan.'
            : 'Top-up dibatalkan.');
    }
}
