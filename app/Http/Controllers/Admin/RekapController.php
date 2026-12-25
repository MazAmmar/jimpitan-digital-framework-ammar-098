<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rumah;
use App\Models\Transaksi;
use App\Services\KreditService;
use App\Support\Waktu;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', substr(Waktu::tanggalRekap(), 0, 7));
        abort_unless(preg_match('/^\d{4}-\d{2}$/', $bulan), 404);

        $awal = Carbon::createFromFormat('Y-m-d', $bulan . '-01')->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();

        $rekap = Transaksi::selectRaw(
            "tanggal_rekap,
             SUM(kredit_admin) AS kredit_admin,
             SUM(biaya_admin) AS biaya_admin,
             SUM(uang_masuk) AS uang_masuk,
             SUM(CASE WHEN jenis = 'jimpitan' AND kunci_unik IS NOT NULL THEN 1 ELSE 0 END) AS jml_scan,
             SUM(CASE WHEN jenis = 'topup' THEN 1 ELSE 0 END) AS jml_topup"
        )
            ->whereBetween('tanggal_rekap', [$awal->toDateString(), $akhir->toDateString()])
            ->groupBy('tanggal_rekap')->orderByDesc('tanggal_rekap')->get();

        return view('admin.rekap', compact('bulan', 'awal', 'rekap'));
    }

    public function show(string $tanggal)
    {
        abort_unless(Carbon::hasFormat($tanggal, 'Y-m-d') && Carbon::createFromFormat('Y-m-d', $tanggal)->format('Y-m-d') === $tanggal, 404);

        $transaksi = Transaksi::with('rumah', 'petugas')->where('tanggal_rekap', $tanggal)->orderBy('id')->get();

        $sudahIds = $transaksi->where('jenis', 'jimpitan')->whereNotNull('kunci_unik')->pluck('rumah_id');
        $belum = Rumah::where('aktif', true)->whereNotIn('id', $sudahIds)->orderBy('rt')->orderBy('urut')->get();

        return view('admin.rekap-hari', compact('tanggal', 'transaksi', 'belum'));
    }

    public function batalkan(Request $request, Transaksi $transaksi, KreditService $kredit)
    {
        try {
            $kredit->batalkanJimpitan($transaksi, $request->user());
        } catch (DomainException $e) {
            return back()->withErrors(['transaksi' => $e->getMessage()]);
        }

        return back()->with('ok', 'Jimpitan dibatalkan. Kredit rumah dikembalikan.');
    }
}
