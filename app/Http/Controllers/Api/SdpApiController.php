<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HistoriGangguan;
use App\Models\LogSdp;
use App\Models\SdpHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SdpApiController extends Controller
{
    public function store(Request $request)
    {
        $kodeDevice = $request->kode_device ?? 'SDP_PD3ST3';

        // 1. Bagian ini dibiarkan tetap sama seperti punyamu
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
        ); //

        $now = Carbon::now();

        // 2. Pencatatan terpisah ke sdp_histories (interval >= 5 menit)
        $recorded5m = $this->catatRiwayatLimaMenit($request, $kodeDevice, $now);

        // 3. Evaluasi gangguan (bagian asli tetap dipertahankan)
        $this->evaluasiGangguan($request, $now);

        return response()->json([
            'status'       => 'success',
            'message'      => 'Data 3-phase SDP berhasil diperbarui (single row)',
            'recorded_5m'  => $recorded5m,
        ], 200);
    }

    private function catatRiwayatLimaMenit(Request $request, string $kodeDevice, Carbon $now): bool
    {
        $lastHistory = SdpHistory::where('kode_device', $kodeDevice)
            ->latest('recorded_at')
            ->first();

        $sudahLimaMenit = !$lastHistory || abs(Carbon::parse($lastHistory->recorded_at)->diffInMinutes($now)) >= 5;

        if (!$sudahLimaMenit) {
            return false;
        }

        SdpHistory::create([
            'kode_device'  => $kodeDevice,
            'voltage_an'   => (float) ($request->voltage_an ?? 0),
            'voltage_bn'   => (float) ($request->voltage_bn ?? 0),
            'voltage_cn'   => (float) ($request->voltage_cn ?? 0),
            'voltage_ab'   => (float) ($request->voltage_ab ?? 0),
            'voltage_bc'   => (float) ($request->voltage_bc ?? 0),
            'voltage_ca'   => (float) ($request->voltage_ca ?? 0),
            'current_a'    => (float) ($request->current_a ?? 0),
            'current_b'    => (float) ($request->current_b ?? 0),
            'current_c'    => (float) ($request->current_c ?? 0),
            'active_power' => (float) ($request->active_power ?? 0),
            'power_factor' => (float) ($request->power_factor ?? 0),
            'frequency'    => (float) ($request->frequency ?? 0),
            'kwh_total'    => (float) ($request->kwh_total ?? 0),
            'recorded_at'  => $now,
        ]);

        return true;
    }

    private function evaluasiGangguan(Request $request, Carbon $now): void
    {
        // Ambil nilai dari $request untuk evaluasi gangguan
        $vAb  = (float) ($request->voltage_ab ?? 0);
        $vBc  = (float) ($request->voltage_bc ?? 0);
        $vCa  = (float) ($request->voltage_ca ?? 0);
        $freq = (float) ($request->frequency ?? 0);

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
        } //
    }
}