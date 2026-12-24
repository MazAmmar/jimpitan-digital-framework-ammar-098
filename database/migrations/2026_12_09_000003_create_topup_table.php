<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topup', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rumah_id')->constrained('rumah')->cascadeOnDelete();
            $t->string('order_id')->nullable()->unique();        // order_id di Midtrans (kosong untuk top-up tunai)
            $t->unsignedInteger('nominal');                      // rupiah, kelipatan 1.000
            $t->unsignedInteger('biaya_admin')->default(0);      // rupiah, ditambahkan ke tagihan
            $t->unsignedInteger('total_bayar');                  // nominal + biaya_admin = gross_amount Midtrans
            $t->integer('kredit');
            $t->string('status')->default('menunggu');           // menunggu|berhasil|kadaluarsa|dibatalkan|gagal
            $t->string('sumber')->nullable();                    // midtrans | tunai
            $t->string('metode')->nullable();                    // payment_type dari Midtrans (qris, bank_transfer, ...)
            $t->string('transaction_id')->nullable();
            $t->string('midtrans_status')->nullable();           // transaction_status terakhir
            $t->string('snap_token')->nullable();
            $t->text('redirect_url')->nullable();
            $t->string('catatan')->nullable();                   // peringatan untuk admin (refund, nominal tidak cocok)
            $t->dateTime('kadaluarsa_pada')->nullable();
            $t->dateTime('dibayar_pada')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topup');
    }
};
