<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HistoriGangguan;
use App\Models\LogSdp;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SdpApiController extends Controller
{
    public function store(Request $request)
    {
        $kodeDevice = $request->kode_device ?? 'SDP_PD3ST3';

        // 1. Bagian ini biarkan tetap sama seperti punyamu
        LogSdp::updateOrCreate(
            ['kode_device' => $kodeDevice], // Kunci pencarian unik
            [
                'voltage_an'   => $request->voltage_an,
                'voltage_bn'   => $request->voltage_bn,
                'voltage_cn'   => $request->voltage_cn,
                'voltage_ab'   => $request->voltage_ab,
                'voltage_bc'   => $request->voltage_bc,
                'voltage_ca'   => $request->voltage_ca,
                'current_a'    => $request->current_a,
                'current_b'    => $request->current_b,
                'current_c'    => $request->current_c,
                'active_power' => $request->active_power,
                'power_factor' => $request->power_factor,
                'frequency'    => $request->frequency,
                'kwh_total'    => $request->kwh_total,
            ]
        );

        // 2. Ambil nilai dari $request untuk evaluasi gangguan (bagian baru)
        $vAb  = (float) ($request->voltage_ab ?? 0);
        $vBc  = (float) ($request->voltage_bc ?? 0);
        $vCa  = (float) ($request->voltage_ca ?? 0);
        $freq = (float) ($request->frequency ?? 0);

        $now = Carbon::now();

        $kondisiGangguan = [
            'Overvoltage'  => ($vAb > 418 || $vBc > 418 || $vCa > 418),
            'Undervoltage' => (($vAb > 0 && $vAb < 342) || ($vBc > 0 && $vBc < 342) || ($vCa > 0 && $vCa < 342)),
            'Flicker'      => ($freq > 0 && $freq < 35),
        ];

        foreach ($kondisiGangguan as $jenis => $sedangGangguan) {
            $logAktif = HistoriGangguan::where('jenis_gangguan', $jenis)
                ->whereNull('waktu_selesai')
                ->latest('waktu_muncul')
                ->first();

            if ($sedangGangguan) {
                if (!$logAktif) {
                    HistoriGangguan::create([
                        'jenis_gangguan' => $jenis,
                        'waktu_muncul'   => $now,
                        'waktu_selesai'  => null,
                        'durasi_detik'   => 0,
                    ]);
                }
            } else {
                if ($logAktif) {
                    $mulai  = Carbon::parse($logAktif->waktu_muncul);
                    $durasi = abs($mulai->diffInSeconds($now));

                    $logAktif->update([
                        'waktu_selesai' => $now,
                        'durasi_detik'  => $durasi,
                    ]);
                }
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data 3-phase SDP berhasil diperbarui (single row)'
        ], 200);
    }
}