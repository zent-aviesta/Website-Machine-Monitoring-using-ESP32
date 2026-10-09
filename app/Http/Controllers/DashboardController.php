<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\MasterMaintenance;
use App\Models\MesinLas;
use App\Models\RiwayatMaintenance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $mesinList = MesinLas::all();
        $masterRules = MasterMaintenance::orderBy('target_jam', 'asc')->get();

        foreach ($mesinList as $mesin) {
            // =========================================================================
            // DETEKSI STATUS DEVICE OFF BERDASARKAN LAST PING / UPDATED_AT
            // =========================================================================
            if ($mesin->updated_at) {
            // Hitung selisih detik dari heartbeat terakhir
            $selisihDetik = $mesin->updated_at->diffInSeconds(now());

            if ($selisihDetik > 30) {
                $mesin->status = 'DEVICE OFF';
            }
        } else {
            $mesin->status = 'DEVICE OFF';
        }

            // 1. Akumulasi jam kerja dipisah per mesin berdasarkan kode_mesin
            $totalDetik = LogAktivitas::where('kode_mesin', $mesin->kode_mesin)->sum('durasi_detik');
            $totalJam = round($totalDetik / 3600, 2);
            $mesin->total_jam_kerja = $totalJam;

            // 2. Cek pemicu maintenance mutlak
            foreach ($masterRules as $rule) {
                if ($totalJam >= $rule->target_jam) {
                    // Cek apakah tugas maintenance ini sudah pernah dibuat untuk mesin ini
                    $exists = RiwayatMaintenance::where('kode_mesin', $mesin->kode_mesin)
                        ->where('target_jam', $rule->target_jam)
                        ->exists();

                    // Jika belum ada, buat peringatan baru (status PENDING)
                    if (!$exists) {
                        RiwayatMaintenance::create([
                            'kode_mesin' => $mesin->kode_mesin,
                            'target_jam' => $rule->target_jam,
                            'judul_tindakan' => $rule->judul_tindakan,
                            'detail_tindakan' => $rule->detail_tindakan,
                            'status' => 'PENDING',
                        ]);
                    }
                }
            }

            // 3. Ambil daftar peringatan PENDING untuk mesin ini
            $mesin->pending_maintenance = RiwayatMaintenance::where('kode_mesin', $mesin->kode_mesin)
                ->where('status', 'PENDING')
                ->get();
        }

        // Ambil 50 log aktivitas terbaru (efisien & pas untuk scrollbar 10 baris)
        $logs = LogAktivitas::orderBy('created_at', 'desc')->take(50)->get();

        // Total jam akumulasi seluruh sistem
        $totalDetikSemua = LogAktivitas::sum('durasi_detik');
        $totalJamSemua = round($totalDetikSemua / 3600, 2);

        return view('dashboard', compact('mesinList', 'logs', 'totalJamSemua'));
    }

    // Fungsi untuk mengubah status peringatan menjadi DONE (Selesai/Reset)
    public function completeMaintenance($id)
    {
        $maintenance = RiwayatMaintenance::findOrFail($id);
        $maintenance->update([
            'status' => 'DONE',
            'waktu_selesai' => now(),
        ]);

        return redirect()->back()->with('success', 'Maintenance berhasil diselesaikan!');
    }
}