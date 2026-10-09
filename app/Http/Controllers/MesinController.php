<?php

namespace App\Http\Controllers;

use App\Models\MesinLas;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class MesinController extends Controller
{
    // Menampilkan daftar seluruh mesin
    public function index()
    {
        $mesinList = MesinLas::all();

        // Hitung total running hour per mesin
        foreach ($mesinList as $mesin) {
            $totalDetik = LogAktivitas::where('kode_mesin', $mesin->kode_mesin)->sum('durasi_detik');
            $mesin->total_jam_kerja = round($totalDetik / 3600, 2);
        }

        return view('mesin.index', compact('mesinList'));
    }

    // Menyimpan mesin las baru
    public function store(Request $request)
    {
        $request->validate([
            'kode_mesin' => 'required|string|unique:mesin_las,kode_mesin',
            'nama_mesin' => 'required|string|max:255',
        ]);

        MesinLas::create([
            'kode_mesin' => strtoupper($request->kode_mesin),
            'nama_mesin' => $request->nama_mesin,
            'status'     => 'OFF',
        ]);

        return redirect()->back()->with('success', 'Mesin las berhasil ditambahkan!');
    }

    // Mengubah data mesin
    public function update(Request $request, $id)
    {
        $mesin = MesinLas::findOrFail($id);

        $request->validate([
            'nama_mesin' => 'required|string|max:255',
        ]);

        $mesin->update([
            'nama_mesin' => $request->nama_mesin,
        ]);

        return redirect()->back()->with('success', 'Data mesin berhasil diperbarui!');
    }

    // Menghapus mesin
    public function destroy($id)
    {
        $mesin = MesinLas::findOrFail($id);
        $mesin->delete();

        return redirect()->back()->with('success', 'Mesin berhasil dihapus!');
    }
}