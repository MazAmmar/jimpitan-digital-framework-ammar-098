<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rumah_id')->constrained('rumah')->cascadeOnDelete();
            $t->string('jenis');                                // topup | jimpitan | pembatalan
            $t->integer('kredit');                              // efek ke kredit rumah (+/-)
            $t->integer('kredit_admin')->default(0);            // efek ke kredit admin (+/-)
            $t->unsignedInteger('biaya_admin')->default(0);     // rupiah (biaya admin top-up)
            $t->unsignedInteger('uang_masuk')->default(0);      // rupiah dibayar lewat Midtrans
            $t->unsignedInteger('uang_tunai')->default(0);      // rupiah diterima tunai oleh bendahara
            $t->integer('saldo_setelah');                       // kredit rumah setelah transaksi
            $t->date('tanggal_rekap');
            $t->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('topup_id')->nullable()->constrained('topup')->nullOnDelete();
            $t->unsignedBigInteger('batal_dari_id')->nullable();
            $t->string('kunci_unik')->nullable()->unique();     // 1 scan per rumah per hari rekap
            $t->string('keterangan')->nullable();
            $t->timestamps();

            $t->index(['tanggal_rekap', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
