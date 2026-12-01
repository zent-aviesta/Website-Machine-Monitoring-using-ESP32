<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistoriGangguan;
use Carbon\Carbon;

class HistoriGangguanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil Parameter Filter (tetap sama)
        $filterGangguan = $request->input('filter_gangguan', 'All');
        $filterWaktu    = $request->input('filter_waktu', 'All');
        $startDate      = $request->input('start_date');
        $endDate        = $request->input('end_date');

        // 2. Query Dasar Histori untuk Tabel (tetap sama)
        $query = HistoriGangguan::query();

        if ($filterGangguan !== 'All') {
            $query->where('jenis_gangguan', $filterGangguan);
        }

        if ($filterWaktu === '1 Week') {
            $query->where('waktu_muncul', '>=', Carbon::now()->subDays(7));
        } elseif ($filterWaktu === '1 Month') {
            $query->where('waktu_muncul', '>=', Carbon::now()->subDays(30));
        } elseif ($filterWaktu === 'Custom' && $startDate && $endDate) {
            $query->whereBetween('waktu_muncul', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        $historis = $query->orderBy('waktu_muncul', 'desc')->get();

        // 3. Hitung Data untuk Pie Chart (diselaraskan dengan filter waktu)
        $chartQuery = HistoriGangguan::query();

        if ($filterWaktu === '1 Week') {
            $chartQuery->where('waktu_muncul', '>=', Carbon::now()->subDays(7));
        } elseif ($filterWaktu === '1 Month') {
            $chartQuery->where('waktu_muncul', '>=', Carbon::now()->subDays(30));
        } elseif ($filterWaktu === 'Custom' && $startDate && $endDate) {
            $chartQuery->whereBetween('waktu_muncul', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        $totalGangguan = (clone $chartQuery)->count();

        $countOver    = (clone $chartQuery)->where('jenis_gangguan', 'Overvoltage')->count();
        $countUnder   = (clone $chartQuery)->where('jenis_gangguan', 'Undervoltage')->count();
        $countFlicker = (clone $chartQuery)->where('jenis_gangguan', 'Flicker')->count();

        $persenOver    = $totalGangguan > 0 ? round(($countOver / $totalGangguan) * 100, 1) : 0;
        $persenUnder   = $totalGangguan > 0 ? round(($countUnder / $totalGangguan) * 100, 1) : 0;
        $persenFlicker = $totalGangguan > 0 ? round(($countFlicker / $totalGangguan) * 100, 1) : 0;

        return view('histori.index', compact(
            'historis',
            'filterGangguan',
            'filterWaktu',
            'startDate',
            'endDate',
            'persenOver',
            'persenUnder',
            'persenFlicker'
        ));
    }
}