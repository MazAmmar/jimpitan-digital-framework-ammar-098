<?php

namespace App\Support;

use App\Models\Pengaturan;
use Carbon\Carbon;
use DateTimeInterface;

class Waktu
{
    public static function zona(): string
    {
        return config('jimpitan.zona_waktu', 'Asia/Jakarta');
    }

    /**
     * Tanggal rekap (Y-m-d). Hari ronda berganti pada "jam_ganti_hari" (mis. 06:00),
     * bukan tengah malam, supaya ronda yang lewat jam 00.00 tetap satu rekap.
     */
    public static function tanggalRekap(?DateTimeInterface $waktu = null): string
    {
        $w = ($waktu ? Carbon::instance($waktu) : Carbon::now())->setTimezone(self::zona());

        return $w->subHours((int) Pengaturan::ambil('jam_ganti_hari'))->toDateString();
    }

    public static function format($waktu, string $format = 'd/m/Y H:i'): string
    {
        if (! $waktu) {
            return '-';
        }

        return Carbon::instance($waktu)->setTimezone(self::zona())->format($format);
    }

    public static function tanggal(string $ymd): string
    {
        return Carbon::parse($ymd)->locale('id')->translatedFormat('l, d F Y');
    }
}
