<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rumah;
use App\Models\Topup;
use App\Services\KreditService;
use DomainException;
use Illuminate\Http\Request;

class TopupController extends Controller
{
    public function index(KreditService $kredit)
    {
        $kredit->kadaluarsakan();

        $menunggu = Topup::with('rumah')->where('status', 'menunggu')->orderBy('kadaluarsa_pada')->get();
        $riwayat = Topup::with('rumah')->where('status', '!=', 'menunggu')->latest('id')->limit(40)->get();
        $rumah = Rumah::where('aktif', true)->orderBy('rt')->orderBy('urut')->get();

        return view('admin.topup', compact('menunggu', 'riwayat', 'rumah'));
    }

    public function tunai(Request $request, KreditService $kredit)
    {
        $data = $request->validate([
            'rumah_id' => 'required|exists:rumah,id',
            'kredit' => 'required|integer|min:1|max:1000',
        ]);

        $rumah = Rumah::findOrFail($data['rumah_id']);

        try {
            $t = $kredit->topupTunai($rumah, (int) $data['kredit'], $request->user());
        } catch (DomainException $e) {
            return back()->withErrors(['kredit' => $e->getMessage()])->withInput();
        }

        return redirect()->route('admin.topup')->with('ok', "Top-up tunai {$rumah->label} dicatat: +{$t->kredit} kredit.");
    }

    public function cek(Topup $topup, KreditService $kredit)
    {
        try {
            $hasil = $kredit->cekStatus($topup);
        } catch (DomainException $e) {
            return back()->withErrors(['topup' => $e->getMessage()]);
        }

        return back()->with('ok', KreditService::pesanStatus($hasil));
    }

    public function batal(Topup $topup, KreditService $kredit)
    {
        $hasil = $kredit->batalkanTopup($topup);

        return back()->with('ok', $hasil === 'sudah_dibayar'
            ? 'Pembayaran ternyata sudah diterima, kredit ditambahkan.'
            : 'Top-up dibatalkan.');
    }

    /** Menutup peringatan (refund, nominal tidak cocok) setelah admin menanganinya. */
    public function tutupCatatan(Topup $topup)
    {
        $topup->update(['catatan' => null]);

        return back()->with('ok', 'Catatan ditutup.');
    }
}
