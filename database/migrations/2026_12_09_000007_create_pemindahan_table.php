<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Uang yang keluar dari saldo jimpitan: dipindah ke kas desa, atau terpotong biaya Midtrans.
        Schema::create('pemindahan', function (Blueprint $t) {
            $t->id();
            $t->string('jenis')->default('kas_desa');           // kas_desa | biaya_gateway
            $t->date('tanggal');
            $t->unsignedInteger('nominal');
            $t->string('catatan')->nullable();
            $t->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemindahan');
    }
};
