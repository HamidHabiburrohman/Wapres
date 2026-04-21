<?php
// app/Http/Controllers/ProspekController.php

namespace App\Http\Controllers;

use App\Models\Prospek;
use App\Models\Perusahaan;
use Illuminate\Http\Request;

class ProspekController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_perusahaan' => 'required|exists:perusahaans,id',
            'tanggal_prospek' => 'required|date',
            'keterangan' => 'nullable'
        ]);
        
        Prospek::create($request->all());
        
        return redirect()->route('input.prospek')->with('success', 'Data prospek berhasil ditambahkan!');
    }
    
    public function destroy(Prospek $prospek)
    {
        $prospek->delete();
        return redirect()->route('input.prospek')->with('success', 'Data prospek dihapus!');
    }
}