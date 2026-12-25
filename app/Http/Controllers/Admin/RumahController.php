<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rumah;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RumahController extends Controller
{
    public function index()
    {
        $rumah = Rumah::orderBy('rt')->orderBy('urut')->get();

        return view('admin.rumah.index', compact('rumah'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rt' => 'required|integer|between:1,99',
            'urut' => 'required|integer|between:1,999',
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:150',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $kode = Rumah::formatKode($data['rt'], $data['urut']);
        if (Rumah::where('kode', $kode)->exists()) {
            return back()->withErrors(['urut' => "Kode $kode sudah dipakai."])->withInput();
        }

        [$rumah, $pin] = Rumah::daftarkan($data);

        return back()->with('ok', "Rumah {$rumah->kode} ditambahkan.")
            ->with('pin', ['kode' => strtolower($rumah->kode), 'pin' => $pin]);
    }

    public function show(Rumah $rumah)
    {
        $riwayat = Transaksi::with('rumah')->where('rumah_id', $rumah->id)->latest('id')->limit(100)->get();

        return view('admin.rumah.show', compact('rumah', 'riwayat'));
    }

    public function update(Request $request, Rumah $rumah)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:150',
            'no_hp' => 'nullable|string|max:20',
        ]);
        $data['aktif'] = $request->boolean('aktif');

        $rumah->update($data);
        $rumah->user?->update(['name' => $data['nama']]);

        return back()->with('ok', 'Data rumah disimpan.');
    }

    public function resetPin(Rumah $rumah)
    {
        $pin = (string) random_int(100000, 999999);
        $username = strtolower($rumah->kode);

        User::updateOrCreate(
            ['rumah_id' => $rumah->id],
            ['name' => $rumah->nama, 'username' => $username, 'email' => $username . '@jimpitan.local',
             'password' => Hash::make($pin), 'role' => 'warga']
        );

        return back()->with('ok', 'PIN baru dibuat.')->with('pin', ['kode' => $username, 'pin' => $pin]);
    }

    public function buatUlangQr(Rumah $rumah)
    {
        $rumah->update(['qr_token' => Str::random(40)]);

        return back()->with('ok', 'QR baru dibuat. QR lama tidak berlaku lagi, cetak ulang stikernya.');
    }

    public function qr()
    {
        $rumah = Rumah::where('aktif', true)->orderBy('rt')->orderBy('urut')->get();

        return view('admin.qr', compact('rumah'));
    }
}
