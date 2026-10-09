<?php

namespace App\Http\Controllers;

use App\Models\MasterMaintenance;
use Illuminate\Http\Request;

class MasterMaintenanceController extends Controller
{
    // Menampilkan daftar aturan/jadwal maintenance
    public function index()
    {
        $jadwalList = MasterMaintenance::orderBy('target_jam', 'asc')->get();
        return view('jadwal.index', compact('jadwalList'));
    }

    // Menyimpan aturan maintenance baru (pemicu jam)
    public function store(Request $request)
    {
        $request->validate([
            'target_jam'      => 'required|numeric|min:1',
            'judul_tindakan'  => 'required|string|max:255',
            'detail_tindakan' => 'nullable|string',
        ]);

        MasterMaintenance::create([
            'target_jam'      => $request->target_jam,
            'judul_tindakan'  => $request->judul_tindakan,
            'detail_tindakan' => $request->detail_tindakan,
        ]);

        return redirect()->back()->with('success', 'Jadwal pemicu maintenance berhasil ditambahkan!');
    }

    // Mengubah aturan maintenance
    public function update(Request $request, $id)
    {
        $rule = MasterMaintenance::findOrFail($id);

        $request->validate([
            'target_jam'      => 'required|numeric|min:1',
            'judul_tindakan'  => 'required|string|max:255',
            'detail_tindakan' => 'nullable|string',
        ]);

        $rule->update([
            'target_jam'      => $request->target_jam,
            'judul_tindakan'  => $request->judul_tindakan,
            'detail_tindakan' => $request->detail_tindakan,
        ]);

        return redirect()->back()->with('success', 'Jadwal maintenance berhasil diperbarui!');
    }

    // Menghapus aturan maintenance
    public function destroy($id)
    {
        $rule = MasterMaintenance::findOrFail($id);
        $rule->delete();

        return redirect()->back()->with('success', 'Jadwal maintenance berhasil dihapus!');
    }
}