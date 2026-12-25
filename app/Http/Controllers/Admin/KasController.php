<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemindahan;
use App\Services\KreditService;
use Illuminate\Http\Request;

class KasController extends Controller
{
    public function index(Request $request, KreditService $kredit)
    {
        $kas = $kredit->ringkasanKas();
        $pemindahan = Pemindahan::latest('tanggal')->latest('id')->limit(50)->get();
        $saldoAsli = $request->filled('saldo_asli') ? (int) preg_replace('/\D/', '', $request->input('saldo_asli')) : null;

        return view('admin.kas', compact('kas', 'pemindahan', 'saldoAsli'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis' => 'required|in:kas_desa,biaya_gateway',
            'tanggal' => 'required|date',
            'nominal' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:150',
        ]);

        Pemindahan::create($data + ['dibuat_oleh' => $request->user()->id]);

        return back()->with('ok', 'Pencatatan disimpan.');
    }

    public function destroy(Pemindahan $pemindahan)
    {
        $pemindahan->delete();

        return back()->with('ok', 'Catatan dihapus.');
    }
}
