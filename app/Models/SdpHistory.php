<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SdpHistory extends Model
{
    use HasFactory;

    protected $table = 'sdp_histories';

    protected $fillable = [
        'kode_device',
        'voltage_an',
        'voltage_bn',
        'voltage_cn',
        'voltage_ab',
        'voltage_bc',
        'voltage_ca',
        'current_a',
        'current_b',
        'current_c',
        'active_power',
        'power_factor',
        'frequency',
        'kwh_total',
        'recorded_at',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
    ];
}