<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\Prospek;
use App\Models\NonProspek;
use App\Models\Closing;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    // Cetak semua data perusahaan
    public function allPerusahaan()
    {
        $perusahaans = Perusahaan::latest()->get();
        $pdf = Pdf::loadView('pdf.perusahaan', compact('perusahaans'));
        return $pdf->download('data_perusahaan_' . date('Y-m-d') . '.pdf');
    }
    
    // Cetak data prospek
    public function prospek()
    {
        $data = Prospek::with('perusahaan')->latest()->get();
        $pdf = Pdf::loadView('pdf.prospek', compact('data'));
        return $pdf->download('data_prospek_' . date('Y-m-d') . '.pdf');
    }
    
    // Cetak data non prospek
    public function nonProspek()
    {
        $data = NonProspek::with('perusahaan')->latest()->get();
        $pdf = Pdf::loadView('pdf.non_prospek', compact('data'));
        return $pdf->download('data_non_prospek_' . date('Y-m-d') . '.pdf');
    }
    
    // Cetak data closing
    public function closing()
    {
        $data = Closing::with('perusahaan')->latest()->get();
        $pdf = Pdf::loadView('pdf.closing', compact('data'));
        return $pdf->download('data_closing_' . date('Y-m-d') . '.pdf');
    }
    
    // Cetak satu perusahaan tertentu
    public function singlePerusahaan(Perusahaan $perusahaan)
    {
        $pdf = Pdf::loadView('pdf.single_perusahaan', compact('perusahaan'));
        return $pdf->download('perusahaan_' . $perusahaan->nama_perusahaan . '.pdf');
    }
}