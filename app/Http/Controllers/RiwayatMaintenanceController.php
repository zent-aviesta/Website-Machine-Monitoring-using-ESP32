<?php

namespace App\Http\Controllers;

use App\Models\RiwayatMaintenance;
use Illuminate\Http\Request;

class RiwayatMaintenanceController extends Controller
{
    // Menampilkan seluruh riwayat maintenance (PENDING & DONE)
    public function index()
    {
        $riwayatList = RiwayatMaintenance::orderBy('created_at', 'desc')->get();
        return view('riwayat.index', compact('riwayatList'));
    }

    // Menandai maintenance sebagai selesai
    public function complete($id)
    {
        $riwayat = RiwayatMaintenance::findOrFail($id);
        $riwayat->update([
            'status'        => 'DONE',
            'waktu_selesai' => now(),
        ]);

        return redirect()->back()->with('success', 'Status maintenance telah diperbarui menjadi DONE!');
    }

    // Menghapus catatan riwayat maintenance jika diperlukan
    public function destroy($id)
    {
        $riwayat = RiwayatMaintenance::findOrFail($id);
        $riwayat->delete();

        return redirect()->back()->with('success', 'Catatan riwayat maintenance berhasil dihapus!');
    }
}