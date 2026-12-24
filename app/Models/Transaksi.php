<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $guarded = [];

    protected $casts = [
        'kredit' => 'integer', 'kredit_admin' => 'integer', 'biaya_admin' => 'integer',
        'uang_masuk' => 'integer', 'uang_tunai' => 'integer', 'saldo_setelah' => 'integer',
    ];

    public function rumah(): BelongsTo
    {
        return $this->belongsTo(Rumah::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /** Jimpitan yang masih berlaku (belum dibatalkan). */
    public function getAktifAttribute(): bool
    {
        return $this->jenis === 'jimpitan' && $this->kunci_unik !== null;
    }

    /** Teks riwayat di sisi rumah/warga. */
    public function getTeksRumahAttribute(): string
    {
        return match ($this->jenis) {
            'topup' => "Top-up +{$this->kredit} kredit",
            'jimpitan' => 'Jimpitan ronda ' . abs($this->kredit) . ' kredit' . ($this->kunci_unik === null ? ' (dibatalkan)' : ''),
            'pembatalan' => "Jimpitan dibatalkan, kredit kembali +{$this->kredit}",
            default => $this->jenis,
        };
    }

    /** Teks riwayat di sisi akun administrator. */
    public function getTeksAdminAttribute(): string
    {
        $label = $this->rumah?->label ?? 'rumah';

        return match ($this->jenis) {
            'jimpitan' => "Kredit akun anda bertambah {$this->kredit_admin} dari {$label}"
                . ($this->kunci_unik === null ? ' (dibatalkan)' : ''),
            'pembatalan' => 'Kredit akun anda berkurang ' . abs($this->kredit_admin) . " (pembatalan {$label})",
            'topup' => $this->biaya_admin > 0
                ? 'Biaya admin Rp' . number_format($this->biaya_admin, 0, ',', '.') . " dari top-up {$label}"
                : "Top-up {$this->kredit} kredit dari {$label} (tanpa biaya admin)",
            default => $this->jenis,
        };
    }
}
