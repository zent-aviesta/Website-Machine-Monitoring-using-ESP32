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
        Schema::create('mesin_las', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mesin')->unique(); // Contoh: WELD_1
            $table->string('nama_mesin');           // Contoh: Mesin Las Area A
            $table->string('status')->default('OFF'); // ON, OFF, DEVICE OFF
            $table->timestamp('last_on')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mesin_las');
    }
};
