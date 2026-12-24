<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Rumah extends Model
{
    protected $table = 'rumah';

    protected $guarded = [];

    protected $casts = ['aktif' => 'boolean', 'kredit' => 'integer'];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function topup(): HasMany
    {
        return $this->hasMany(Topup::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'rumah_id');
    }

    /** Contoh: "Rumah Pak Budi RT01-01" */
    public function getLabelAttribute(): string
    {
        return "Rumah {$this->nama} {$this->kode}";
    }

    public static function formatKode(int $rt, int $urut): string
    {
        return sprintf('RT%02d-%02d', $rt, $urut);
    }

    /** Buat rumah sekaligus akun loginnya. Mengembalikan [rumah, pin]. */
    public static function daftarkan(array $d, ?string $pin = null): array
    {
        $pin ??= (string) random_int(100000, 999999);
        $kode = self::formatKode((int) $d['rt'], (int) $d['urut']);

        return DB::transaction(function () use ($d, $kode, $pin) {
            $rumah = static::create([
                'kode' => $kode,
                'rt' => (int) $d['rt'],
                'urut' => (int) $d['urut'],
                'nama' => $d['nama'],
                'alamat' => $d['alamat'] ?? null,
                'no_hp' => $d['no_hp'] ?? null,
                'qr_token' => Str::random(40),
            ]);

            $username = strtolower($kode);
            User::create([
                'name' => $d['nama'],
                'username' => $username,
                'email' => $username . '@jimpitan.local',
                'password' => Hash::make($pin),
                'role' => 'warga',
                'rumah_id' => $rumah->id,
            ]);

            return [$rumah, $pin];
        });
    }
}
