<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rumah;
use App\Models\Topup;
use App\Models\Transaksi;
use App\Services\KreditService;
use App\Support\Waktu;

class DashboardController extends Controller
{
    public function index(KreditService $kredit)
    {
        $kredit->kadaluarsakan();
        $tanggal = Waktu::tanggalRekap();

        $hariIni = Transaksi::where('tanggal_rekap', $tanggal);
        $kreditAdmin = (int) (clone $hariIni)->sum('kredit_admin');
        $biayaAdmin = (int) (clone $hariIni)->sum('biaya_admin');

        $sudahIds = Transaksi::where('tanggal_rekap', $tanggal)->where('jenis', 'jimpitan')
            ->whereNotNull('kunci_unik')->pluck('rumah_id');

        $belum = Rumah::where('aktif', true)->whereNotIn('id', $sudahIds)->orderBy('rt')->orderBy('urut')->get();
        $totalAktif = Rumah::where('aktif', true)->count();
        $minus = Rumah::where('kredit', '<', 0)->orderBy('kredit')->get();

        $menunggu = Topup::where('status', 'menunggu')->count();
        $perluDicek = Topup::whereNotNull('catatan')->count();
        $kas = $kredit->ringkasanKas();

        return view('admin.dashboard', compact(
            'tanggal', 'kreditAdmin', 'biayaAdmin', 'sudahIds', 'belum', 'totalAktif',
            'minus', 'menunggu', 'perluDicek', 'kas'
        ));
    }
}
