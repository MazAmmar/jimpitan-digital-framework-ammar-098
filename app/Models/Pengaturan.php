<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    public $timestamps = false;

    protected $guarded = [];

    public const BAWAAN = [
        'nominal_jimpitan' => 1,       // kredit yang dipotong per scan
        'jam_ganti_hari' => 6,         // hari rekap berganti pukul 06:00
        'batas_minus' => -30,          // peringatan jika kredit rumah di bawah ini
        'topup_minimum' => 20000,      // rupiah
        'topup_kadaluarsa_jam' => 24,
        'biaya_admin_topup' => 500,    // rupiah, ditambahkan ke tagihan tiap top-up
    ];

    protected static array $cache = [];

    public static function ambil(string $kunci)
    {
        if (! array_key_exists($kunci, static::$cache)) {
            $baris = static::where('kunci', $kunci)->first();
            static::$cache[$kunci] = $baris ? $baris->nilai : (self::BAWAAN[$kunci] ?? null);
        }

        return static::$cache[$kunci];
    }

    public static function simpan(string $kunci, $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai]);
        unset(static::$cache[$kunci]);
    }
}
