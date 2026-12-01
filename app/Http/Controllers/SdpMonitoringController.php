<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogSdp;

class SdpMonitoringController extends Controller
{
    public function index()
    {
        // Ambil log terbaru yang dikirim ESP32
        $latestLog = LogSdp::latest()->first();

        // Jika data belum ada (kosong), set nilai default 0
        $dataSdp = [
            'voltage_ab'   => $latestLog->voltage_ab ?? 0,
            'voltage_bc'   => $latestLog->voltage_bc ?? 0,
            'voltage_ca'   => $latestLog->voltage_ca ?? 0,
            'voltage_an'   => $latestLog->voltage_an ?? 0,
            'voltage_bn'   => $latestLog->voltage_bn ?? 0,
            'voltage_cn'   => $latestLog->voltage_cn ?? 0,
            'current_a'    => $latestLog->current_a ?? 0,
            'current_b'    => $latestLog->current_b ?? 0,
            'current_c'    => $latestLog->current_c ?? 0,
            'active_power' => $latestLog->active_power ?? 0,
            'power_factor' => $latestLog->power_factor ?? 0,
            'frequency'    => $latestLog->frequency ?? 0,
            'kwh_total'    => $latestLog->kwh_total ?? 0,
            'updated_at'   => $latestLog ? $latestLog->updated_at->format('d M Y, H:i:s') : 'Belum ada data',
        ];

        return view('sdp.index', compact('dataSdp'));
    }
}