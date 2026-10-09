<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterMaintenanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = \Carbon\Carbon::now();

        DB::table('master_maintenance')->insert([
            [
                'target_jam' => 0.01,
                'judul_tindakan' => 'Pembersihan Debu & Filter Air Cooling',
                'detail_tindakan' => 'Pembersihan filter udara/fan pendingin dan pemeriksaan debu pada bagian sirkulasi komponen utama.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'target_jam' => 0.05,
                'judul_tindakan' => 'Inspeksi Kabel & Konektor Las',
                'detail_tindakan' => 'Pemeriksaan kondisi fisik kabel input/output, klem massa, dan torch dari keausan atau longgar.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'target_jam' => 0.1,
                'judul_tindakan' => 'Kalibrasi Output & Kalibrasi Arus',
                'detail_tindakan' => 'Pengujian dan kalibrasi presisi arus output las menggunakan Clamp Meter / Power Analyzer.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'target_jam' => 0.2,
                'judul_tindakan' => 'Overhaul & Inspeksi Komponen Internal',
                'detail_tindakan' => 'Inspeksi menyeluruh modul inverter/IGBT, kondensator, isolasi kelistrikan, dan penggantian komponen haus.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}