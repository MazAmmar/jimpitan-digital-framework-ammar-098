<?php

namespace App\Services;

use App\Models\Rumah;
use App\Models\Topup;
use DomainException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Pembungkus tipis untuk API Midtrans (Snap + Core API) lewat HTTP client Laravel.
 */
class MidtransService
{
    public function terkonfigurasi(): bool
    {
        return (string) config('jimpitan.midtrans.server_key') !== '';
    }

    public function produksi(): bool
    {
        return filter_var(config('jimpitan.midtrans.production'), FILTER_VALIDATE_BOOLEAN);
    }

    private function kunci(): string
    {
        $kunci = (string) config('jimpitan.midtrans.server_key');
        if ($kunci === '') {
            throw new DomainException('Midtrans belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY di file .env.');
        }

        return $kunci;
    }

    private function http(): PendingRequest
    {
        return Http::withBasicAuth($this->kunci(), '')->acceptJson()->timeout(20);
    }

    private function apiUrl(): string
    {
        return $this->produksi() ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
    }

    private function snapUrl(): string
    {
        return ($this->produksi() ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com') . '/snap/v1/transactions';
    }

    /** Membuat transaksi Snap. Mengembalikan ['token' => ..., 'redirect_url' => ...]. */
    public function buatTransaksi(Topup $topup, Rumah $rumah, int $jamKadaluarsa): array
    {
        $item = [['id' => 'TOPUP', 'price' => $topup->nominal, 'quantity' => 1, 'name' => "Top-up {$topup->kredit} kredit"]];
        if ($topup->biaya_admin > 0) {
            $item[] = ['id' => 'ADMIN', 'price' => $topup->biaya_admin, 'quantity' => 1, 'name' => 'Biaya admin'];
        }

        $body = [
            'transaction_details' => ['order_id' => $topup->order_id, 'gross_amount' => $topup->total_bayar],
            'item_details' => $item,   // jumlahnya harus sama persis dengan gross_amount
            'customer_details' => ['first_name' => Str::limit($rumah->nama, 50, '')],
            'expiry' => ['unit' => 'hours', 'duration' => $jamKadaluarsa],
            'callbacks' => ['finish' => route('warga.beranda')],
        ];

        $dibatasi = array_values(array_filter(array_map('trim', explode(',', (string) config('jimpitan.midtrans.enabled_payments')))));
        if ($dibatasi) {
            $body['enabled_payments'] = $dibatasi;
        }

        $res = $this->http()->post($this->snapUrl(), $body);

        if (! $res->successful() || ! $res->json('redirect_url')) {
            Log::warning('Midtrans menolak pembuatan transaksi', ['status' => $res->status(), 'body' => $res->body()]);
            throw new DomainException('Midtrans menolak permintaan: ' . ($res->json('error_messages.0') ?? 'HTTP ' . $res->status()));
        }

        return ['token' => $res->json('token'), 'redirect_url' => $res->json('redirect_url')];
    }

    /** Status terbaru. Null jika pembeli belum memilih metode bayar (Midtrans membalas 404). */
    public function status(string $orderId): ?array
    {
        $res = $this->http()->get($this->apiUrl() . '/v2/' . rawurlencode($orderId) . '/status');

        if ($res->status() === 404) {
            return null;
        }
        if (! $res->successful()) {
            throw new DomainException('Gagal memeriksa status ke Midtrans (HTTP ' . $res->status() . ').');
        }

        $data = $res->json();

        // Midtrans kadang membalas HTTP 200 dengan status_code 404 di dalam isinya.
        return (string) ($data['status_code'] ?? '') === '404' ? null : $data;
    }

    /** Membatalkan transaksi yang masih pending (best effort). */
    public function batalkan(string $orderId): bool
    {
        $res = $this->http()->post($this->apiUrl() . '/v2/' . rawurlencode($orderId) . '/cancel');

        return $res->successful();
    }

    /** signature_key = SHA512(order_id + status_code + gross_amount + ServerKey) */
    public function tandaTanganSah(array $d): bool
    {
        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key'] as $k) {
            if (! isset($d[$k]) || ! is_scalar($d[$k])) {
                return false;
            }
        }

        $hitung = hash('sha512', $d['order_id'] . $d['status_code'] . $d['gross_amount'] . $this->kunci());

        return hash_equals($hitung, (string) $d['signature_key']);
    }
}
