<?php

namespace App\Http\Controllers;

use App\Models\Closing;
use Illuminate\Http\Request;

class ClosingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_perusahaan' => 'required|exists:perusahaans,id',
            'tanggal_pembelian' => 'required|date',
            'tanggal_pengiriman' => 'nullable|date',
            'produk_dibeli' => 'required'
        ]);
        
        Closing::create($request->all());
        
        return redirect()->route('input.closing')->with('success', 'Data closing berhasil ditambahkan!');
    }
    
    public function destroy(Closing $closing)
    {
        $closing->delete();
        return redirect()->route('input.closing')->with('success', 'Data closing dihapus!');
    }
}