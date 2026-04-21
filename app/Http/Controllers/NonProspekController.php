<?php
// app/Http/Controllers/NonProspekController.php

namespace App\Http\Controllers;

use App\Models\NonProspek;
use Illuminate\Http\Request;

class NonProspekController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_perusahaan' => 'required|exists:perusahaans,id',
            'tanggal_non_prospek' => 'required|date',
            'alasan' => 'nullable'
        ]);
        
        NonProspek::create($request->all());
        
        return redirect()->route('input.nonprospek')->with('success', 'Data non prospek berhasil ditambahkan!');
    }
    
    public function destroy(NonProspek $nonProspek)
    {
        $nonProspek->delete();
        return redirect()->route('input.nonprospek')->with('success', 'Data non prospek dihapus!');
    }
}