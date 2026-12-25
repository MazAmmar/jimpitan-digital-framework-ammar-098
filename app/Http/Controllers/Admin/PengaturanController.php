<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    private const KUNCI = ['nominal_jimpitan', 'jam_ganti_hari', 'batas_minus', 'topup_minimum', 'topup_kadaluarsa_jam', 'biaya_admin_topup'];

    public function edit(MidtransService $midtrans)
    {
        $nilai = [];
        foreach (self::KUNCI as $k) {
            $nilai[$k] = Pengaturan::ambil($k);
        }

        $midtransAktif = $midtrans->terkonfigurasi();
        $produksi = $midtrans->produksi();

        return view('admin.pengaturan', compact('nilai', 'midtransAktif', 'produksi'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nominal_jimpitan' => 'required|integer|min:1|max:100',
            'jam_ganti_hari' => 'required|integer|between:0,12',
            'batas_minus' => 'required|integer|max:0',
            'topup_minimum' => 'required|integer|min:1000',
            'topup_kadaluarsa_jam' => 'required|integer|between:1,168',
            'biaya_admin_topup' => 'required|integer|between:0,20000',
        ]);

        if ($data['topup_minimum'] % 1000 !== 0) {
            return back()->withErrors(['topup_minimum' => 'Top-up minimum harus kelipatan Rp1.000.'])->withInput();
        }

        foreach ($data as $k => $v) {
            Pengaturan::simpan($k, $v);
        }

        return back()->with('ok', 'Pengaturan disimpan.');
    }
}
