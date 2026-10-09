<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        // 1. Tabel Master Jadwal Maintenance (Acuan Mutlak)
        Schema::create('master_maintenance', function (Blueprint $table) {
            $table->id();
            $table->float('target_jam'); // Contoh: 100, 200, 300
            $table->string('judul_tindakan'); // Contoh: Pembersihan Filter & Fan
            $table->text('detail_tindakan'); // Detail prosedur tindakan
            $table->timestamps();
        });

        // 2. Tabel Riwayat Peringatan & Checklist Maintenance Per Mesin
        Schema::create('riwayat_maintenance', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mesin'); // Relasi ke mesin_las
            $table->float('target_jam'); 
            $table->string('judul_tindakan');
            $table->text('detail_tindakan');
            $table->enum('status', ['PENDING', 'DONE'])->default('PENDING');
            $table->timestamp('waktu_selesai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_maintenance');
        Schema::dropIfExists('master_maintenance');
    }
};
