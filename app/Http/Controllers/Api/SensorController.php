<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\MesinLas;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SensorController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi input dari ESP32
        $request->validate([
            'kode_mesin'   => 'required|string',
            'status_mesin' => 'required|string',
            'durasi_detik' => 'nullable|numeric',
            'persen_jam'   => 'nullable|numeric',
        ]);

        $kodeMesin   = $request->kode_mesin;
        $statusMesin = strtoupper($request->status_mesin);
        $durasiDetik = $request->durasi_detik ?? 0;
        $persenJam   = $request->persen_jam ?? 0;

        // 2. Simpan / Cari data Master Mesin Las
        $mesin = MesinLas::firstOrCreate(
            ['kode_mesin' => $kodeMesin],
            ['nama_mesin' => 'Mesin Las ' . $kodeMesin, 'status' => $statusMesin]
        );

        $mesin->status = $statusMesin;
        if ($statusMesin === 'ON') {
            $mesin->last_on = Carbon::now();
        }
        
        $mesin->touch(); 
        $mesin->save();

        // 3. Simpan riwayat ke tabel log_aktivitas
        $log = LogAktivitas::create([
            'kode_mesin'   => $kodeMesin,
            'status_mesin' => $statusMesin,
            'durasi_detik' => $durasiDetik,
            'persen_jam'   => $persenJam,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil disimpan',
            'data'    => $log
        ], 201);
    }
}