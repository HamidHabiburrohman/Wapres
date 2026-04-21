<?php
// app/Http/Controllers/LaporanController.php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Perusahaan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function store(Request $request, Perusahaan $perusahaan)
    {
        $request->validate([
            'laporan_detail' => 'required',
            'tanggal_laporan' => 'required|date'
        ]);
        
        Laporan::create([
            'id_perusahaan' => $perusahaan->id,
            'laporan_detail' => $request->laporan_detail,
            'tanggal_laporan' => $request->tanggal_laporan
        ]);
        
        return redirect()->route('perusahaan.show', $perusahaan)->with('success', 'Laporan ditambahkan!');
    }
    
    public function destroy(Laporan $laporan)
    {
        $perusahaanId = $laporan->id_perusahaan;
        $laporan->delete();
        
        return redirect()->route('perusahaan.show', $perusahaanId)->with('success', 'Laporan dihapus!');
    }
}