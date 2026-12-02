<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sdp_histories', function (Blueprint $table) {
            $table->id();
            $table->string('kode_device')->default('SDP_PD3ST3')->index();

            $table->float('voltage_an')->default(0);
            $table->float('voltage_bn')->default(0);
            $table->float('voltage_cn')->default(0);
            $table->float('voltage_ab')->default(0);
            $table->float('voltage_bc')->default(0);
            $table->float('voltage_ca')->default(0);
            $table->float('current_a')->default(0);
            $table->float('current_b')->default(0);
            $table->float('current_c')->default(0);
            $table->float('active_power')->default(0);
            $table->float('power_factor')->default(0);
            $table->float('frequency')->default(0);
            $table->float('kwh_total')->default(0);

            $table->dateTime('recorded_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sdp_histories');
    }
};