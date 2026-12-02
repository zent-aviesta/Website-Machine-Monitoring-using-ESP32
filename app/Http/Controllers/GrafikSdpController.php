<?php

namespace App\Http\Controllers;

use App\Models\SdpHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GrafikSdpController extends Controller
{
    public function index(Request $request)
    {
        $filterWaktu = $request->input('filter_waktu', '24h');
        $startDate   = $request->input('start_date');
        $endDate     = $request->input('end_date');
        $kodeDevice  = $request->input('kode_device', 'SDP_PD3ST3');

        $query = SdpHistory::where('kode_device', $kodeDevice);

        if ($filterWaktu === '24h') {
            $query->where('recorded_at', '>=', Carbon::now()->subHours(24));
        } elseif ($filterWaktu === 'today') {
            $query->where('recorded_at', '>=', Carbon::today()->startOfDay());
        } elseif ($filterWaktu === '7d') {
            $query->where('recorded_at', '>=', Carbon::now()->subDays(7));
        } elseif ($filterWaktu === 'custom' && $startDate && $endDate) {
            $query->whereBetween('recorded_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        }

        $histories = $query->orderBy('recorded_at', 'asc')->get();

        $labels = $histories->map(function ($item) {
            return Carbon::parse($item->recorded_at)->format('d/m H:i');
        })->values();

        $series = [
            'voltage_an'   => $histories->pluck('voltage_an')->values(),
            'voltage_bn'   => $histories->pluck('voltage_bn')->values(),
            'voltage_cn'   => $histories->pluck('voltage_cn')->values(),
            'voltage_ab'   => $histories->pluck('voltage_ab')->values(),
            'voltage_bc'   => $histories->pluck('voltage_bc')->values(),
            'voltage_ca'   => $histories->pluck('voltage_ca')->values(),
            'current_a'    => $histories->pluck('current_a')->values(),
            'current_b'    => $histories->pluck('current_b')->values(),
            'current_c'    => $histories->pluck('current_c')->values(),
            'frequency'    => $histories->pluck('frequency')->values(),
            'active_power' => $histories->pluck('active_power')->values(),
        ];

        $devices = SdpHistory::select('kode_device')->distinct()->pluck('kode_device');
        if ($devices->isEmpty()) {
            $devices = collect(['SDP_PD3ST3']);
        }

        return view('grafik-sdp.index', compact(
            'labels',
            'series',
            'filterWaktu',
            'startDate',
            'endDate',
            'kodeDevice',
            'devices',
            'histories'
        ));
    }
}