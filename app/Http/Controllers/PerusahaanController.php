<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\Prospek;
use App\Models\NonProspek;
use App\Models\Closing;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{
    public function index(Request $request)
    {
        $query = Perusahaan::query();
        
        if ($request->search && $request->search != '') {
            $query->where('nama_perusahaan', 'like', '%' . $request->search . '%')
                  ->orWhere('alamat', 'like', '%' . $request->search . '%');
        }
        
        if ($request->kategori && $request->kategori != '') {
            $query->where('kategori', 'like', '%' . $request->kategori . '%');
        }
        
        $perusahaans = $query->latest()->paginate(15);
        return view('perusahaan.index', compact('perusahaans'));
    }
    
    public function create()
    {
        return view('perusahaan.create');
    }
    
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'nama_perusahaan' => 'required|max:200',
            'no_tlp' => 'required|max:20',
            'alamat' => 'required',
            'kategori' => 'required|max:100',
            'gmaps_url' => 'nullable|url'
        ]);
        
        // Simpan data
        Perusahaan::create([
            'nama_perusahaan' => $request->nama_perusahaan,
            'no_tlp' => $request->no_tlp,
            'alamat' => $request->alamat,
            'kategori' => $request->kategori,
            'gmaps_url' => $request->gmaps_url
        ]);
        
        return redirect()->route('perusahaan.index')
            ->with('success', 'Data perusahaan berhasil ditambahkan!');
    }
    
    public function show(Perusahaan $perusahaan)
    {
        $perusahaan->load(['prospek', 'nonProspek', 'closing', 'laporans']);
        return view('perusahaan.show', compact('perusahaan'));
    }
    
    public function edit(Perusahaan $perusahaan)
    {
        return view('perusahaan.edit', compact('perusahaan'));
    }
    
    public function update(Request $request, Perusahaan $perusahaan)
    {
        $request->validate([
            'nama_perusahaan' => 'required|max:200',
            'no_tlp' => 'required|max:20',
            'alamat' => 'required',
            'kategori' => 'required|max:100',
            'gmaps_url' => 'nullable|url'
        ]);
        
        $perusahaan->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'no_tlp' => $request->no_tlp,
            'alamat' => $request->alamat,
            'kategori' => $request->kategori,
            'gmaps_url' => $request->gmaps_url
        ]);
        
        return redirect()->route('perusahaan.index')
            ->with('success', 'Data perusahaan berhasil diperbarui!');
    }
    
    public function destroy(Perusahaan $perusahaan)
    {
        $perusahaan->delete();
        return redirect()->route('perusahaan.index')
            ->with('success', 'Data perusahaan berhasil dihapus!');
    }
    
    public function setStatus(Request $request, Perusahaan $perusahaan)
    {
        // Hapus status lama
        $perusahaan->prospek()->delete();
        $perusahaan->nonProspek()->delete();
        $perusahaan->closing()->delete();
        
        switch ($request->status) {
            case 'Prospek':
                Prospek::create([
                    'id_perusahaan' => $perusahaan->id,
                    'keterangan' => $request->keterangan,
                    'tanggal_prospek' => now()
                ]);
                break;
            case 'Non Prospek':
                NonProspek::create([
                    'id_perusahaan' => $perusahaan->id,
                    'alasan' => $request->alasan,
                    'tanggal_non_prospek' => now()
                ]);
                break;
            case 'Closing':
                Closing::create([
                    'id_perusahaan' => $perusahaan->id,
                    'produk_dibeli' => $request->produk_dibeli,
                    'tanggal_pembelian' => now()
                ]);
                break;
        }
        
        return redirect()->route('perusahaan.show', $perusahaan)
            ->with('success', 'Status berhasil diubah!');
    }
}