<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('log_sdp', function (Blueprint $table) {
            $table->id();
            $table->string('kode_device')->default('SDP_PD3ST3');
            
            // Tegangan Phasa ke Netral (L-N)
            $table->float('voltage_an')->nullable();
            $table->float('voltage_bn')->nullable();
            $table->float('voltage_cn')->nullable();
            
            // Tegangan Phasa ke Phasa (L-L)
            $table->float('voltage_ab')->nullable();
            $table->float('voltage_bc')->nullable();
            $table->float('voltage_ca')->nullable();
            
            // Arus per Phasa (R, S, T / L1, L2, L3)
            $table->float('current_a')->nullable();
            $table->float('current_b')->nullable();
            $table->float('current_c')->nullable();
            
            // Parameter Daya & Sistem Lainnya
            $table->float('active_power')->nullable(); // kW
            $table->float('power_factor')->nullable(); // Cos Phi
            $table->float('frequency')->nullable();    // Hz
            $table->float('kwh_total')->nullable();    // kWh
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_sdps');
    }
};
