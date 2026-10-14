<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\MesinLas;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RiwayatJamKerjaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Default filter tanggal: 7 hari terakhir sampai hari ini
        $startDate = $request->input('start_date', Carbon::now()->subDays(6)->format('Y-m-d'));
        $endDate   = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Hitung jumlah hari dalam rentang filter
        $start = Carbon::parse($startDate)->startOfDay();
        $end   = Carbon::parse($endDate)->endOfDay();
        $totalHari = $start::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;

        // Target jam kerja per hari = 8 jam (28.800 detik)
        $targetDetikPerHari = 8 * 3600; 
        $totalTargetDetikSemuaHari = $totalHari * $targetDetikPerHari;

        $mesinList = MesinLas::all();
        $dataEfisiensiMesin = [];

        $totalDetikOnSemua = 0;
        $totalDetikOffSemua = 0;

        foreach ($mesinList as $mesin) {
            // Ambil semua log aktivitas mesin ini pada rentang tanggal
            $logs = LogAktivitas::where('kode_mesin', $mesin->kode_mesin)
                ->whereBetween('created_at', [$start, $end])
                ->get();

            $detikOn = 0;
            $detikOff = 0;

            foreach ($logs as $log) {
                $waktuLog = Carbon::parse($log->created_at);
                $jam = $waktuLog::parse($log->created_at)->format('H:i:s');

                // Filter hanya menghitung log pada jam kerja: 08:00 - 12:00 DAN 13:00 - 17:00
                if (($jam >= '08:00:00' && $jam < '12:00:00') || ($jam >= '13:00:00' && $jam <= '17:00:00')) {
                    if (strtoupper($log->status_mesin) === 'ON') {
                        $detikOn += $log->durasi_detik;
                    } else if (strtoupper($log->status_mesin) === 'OFF') {
                        $detikOff += $log->durasi_detik;
                    }
                }
            }

            // Batasi agar durasi tidak melebihi total target detik
            $detikOn = min($detikOn, $totalTargetDetikSemuaHari);
            $detikOff = min($detikOff, $totalTargetDetikSemuaHari - $detikOn);

            // Hitung persentase per mesin
            $persenOn  = $totalTargetDetikSemuaHari > 0 ? round(($detikOn / $totalTargetDetikSemuaHari) * 100, 1) : 0;
            $persenOff = $totalTargetDetikSemuaHari > 0 ? round(($detikOff / $totalTargetDetikSemuaHari) * 100, 1) : 0;
            
            // Merah = sisa persentase dari 100%
            $persenUnused = max(0, round(100 - $persenOn - $persenOff, 1));

            $dataEfisiensiMesin[] = [
                'kode_mesin'    => $mesin->kode_mesin,
                'nama_mesin'    => $mesin->nama_mesin,
                'persen_on'     => $persenOn,
                'persen_off'    => $persenOff,
                'persen_unused' => $persenUnused,
            ];

            $totalDetikOnSemua += $detikOn;
            $totalDetikOffSemua += $detikOff;
        }

        // 2. Hitung Rata-Rata Seluruh Mesin
        $jumlahMesin = max(1, count($mesinList));
        $totalCapacitySemuaMesin = $totalTargetDetikSemuaHari * $jumlahMesin;

        $avgPersenOn  = $totalCapacitySemuaMesin > 0 ? round(($totalDetikOnSemua / $totalCapacitySemuaMesin) * 100, 1) : 0;
        $avgPersenOff = $totalCapacitySemuaMesin > 0 ? round(($totalDetikOffSemua / $totalCapacitySemuaMesin) * 100, 1) : 0;
        $avgPersenUnused = max(0, round(100 - $avgPersenOn - $avgPersenOff, 1));

        $rataRataSistem = [
            'persen_on'     => $avgPersenOn,
            'persen_off'    => $avgPersenOff,
            'persen_unused' => $avgPersenUnused,
        ];

        return view('riwayat_jam_kerja.index', compact(
            'dataEfisiensiMesin',
            'rataRataSistem',
            'startDate',
            'endDate'
        ));
    }
}