<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Topup extends Model
{
    protected $table = 'topup';

    protected $guarded = [];

    protected $casts = [
        'kadaluarsa_pada' => 'datetime', 'dibayar_pada' => 'datetime',
        'nominal' => 'integer', 'biaya_admin' => 'integer', 'total_bayar' => 'integer', 'kredit' => 'integer',
    ];

    public function rumah(): BelongsTo
    {
        return $this->belongsTo(Rumah::class);
    }
}
