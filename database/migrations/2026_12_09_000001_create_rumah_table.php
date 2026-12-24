<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rumah', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();               // contoh: RT01-01
            $t->unsignedTinyInteger('rt');
            $t->unsignedSmallInteger('urut');
            $t->string('nama');                         // contoh: Pak Budi
            $t->string('alamat')->nullable();
            $t->string('no_hp')->nullable();
            $t->string('qr_token', 64)->unique();       // isi QR, acak
            $t->integer('kredit')->default(0);          // boleh minus
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rumah');
    }
};
