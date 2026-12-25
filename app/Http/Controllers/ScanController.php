<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use App\Models\Transaksi;
use App\Services\KreditService;
use App\Support\Waktu;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index()
    {
        $tanggal = Waktu::tanggalRekap();

        $sudah = Transaksi::with('rumah')
            ->where('tanggal_rekap', $tanggal)->where('jenis', 'jimpitan')->whereNotNull('kunci_unik')
            ->latest('id')->get();

        $belum = Rumah::where('aktif', true)->whereNotIn('id', $sudah->pluck('rumah_id'))
            ->orderBy('rt')->orderBy('urut')->get();

        $totalAktif = Rumah::where('aktif', true)->count();

        return view('scan', compact('tanggal', 'sudah', 'belum', 'totalAktif'));
    }

    public function store(Request $request, KreditService $kredit)
    {
        // Pencatatan hanya dapat dilakukan melalui token QR rumah.
        $data = $request->validate([
            'token' => 'required|string|max:100',
        ]);

        $rumah = Rumah::where('qr_token', $data['token'])->first();

        if (! $rumah) {
            return response()->json(['status' => 'tidak_dikenal', 'pesan' => 'QR atau kode rumah tidak dikenali.']);
        }

        $hasil = $kredit->scan($rumah, $request->user());

        $tanggal = Waktu::tanggalRekap();
        $jumlah = Transaksi::where('tanggal_rekap', $tanggal)->where('jenis', 'jimpitan')->whereNotNull('kunci_unik')->count();

        return response()->json([
            'status' => $hasil['status'],
            'pesan' => $hasil['pesan'],
            'kode' => $rumah->kode,
            'nama' => $rumah->nama,
            'label' => $rumah->label,
            'kredit' => $rumah->kredit,
            'minus' => $hasil['minus'] ?? ($rumah->kredit < 0),
            'lewat_batas' => $hasil['lewat_batas'] ?? false,
            'jumlah' => $jumlah,
            'waktu' => Waktu::format(now(), 'H:i'),
        ]);
    }
}
