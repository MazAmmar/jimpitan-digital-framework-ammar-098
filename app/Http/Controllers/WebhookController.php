<?php

namespace App\Http\Controllers;

use App\Models\Topup;
use App\Services\KreditService;
use App\Services\MidtransService;
use DomainException;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    /**
     * Notifikasi pembayaran (HTTP notification) dari Midtrans.
     * Dibalas 200 agar Midtrans berhenti mengulang, kecuali saat benar-benar gagal diproses (500 => Midtrans mencoba lagi).
     */
    public function midtrans(Request $request, MidtransService $midtrans, KreditService $kredit)
    {
        $data = $request->json()->all() ?: $request->all();

        try {
            $sah = $midtrans->tandaTanganSah($data);
        } catch (DomainException) {
            return response()->json(['status' => 'midtrans_belum_dikonfigurasi'], 503);
        }

        if (! $sah) {
            return response()->json(['status' => 'tanda_tangan_tidak_sah'], 403);
        }

        $topup = Topup::where('order_id', (string) $data['order_id'])->first();

        if (! $topup) {
            // Mis. tombol "Test notification" di dashboard Midtrans, atau order dari aplikasi lain.
            return response()->json(['status' => 'order_tidak_dikenal']);
        }

        return response()->json(['status' => $kredit->terapkanStatusMidtrans($topup, $data)]);
    }
}
