<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MesinLasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = \Carbon\Carbon::now();

        DB::table('mesin_las')->insert([
            [
                'kode_mesin' => 'WELD_1',
                'nama_mesin' => 'Mesin Las',
                'status' => 'OFF',
                'last_on' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mesin' => 'WELD_2',
                'nama_mesin' => 'Mesin Las',
                'status' => 'OFF',
                'last_on' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mesin' => 'WELD_3',
                'nama_mesin' => 'Mesin Las',
                'status' => 'OFF',
                'last_on' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mesin' => 'WELD_4',
                'nama_mesin' => 'Mesin Las',
                'status' => 'OFF',
                'last_on' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mesin' => 'WELD_5',
                'nama_mesin' => 'Mesin Las',
                'status' => 'OFF',
                'last_on' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}