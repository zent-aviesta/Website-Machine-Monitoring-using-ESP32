<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Menggunakan CREATE karena tabel dibuat baru dari awal saat migrate:fresh
        Schema::create('histori_gangguans', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_gangguan');
            $table->dateTime('waktu_muncul');
            $table->dateTime('waktu_selesai')->nullable();
            $table->integer('durasi_detik')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('histori_gangguans');
    }
};