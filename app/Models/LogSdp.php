<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogSdp extends Model
{
    use HasFactory;

    protected $table = 'log_sdp';
    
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
        'kwh_total'
    ];
}