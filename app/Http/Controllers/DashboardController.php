<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\Prospek;
use App\Models\NonProspek;
use App\Models\Closing;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total data
        $totalPerusahaan = Perusahaan::count();
        $totalProspek = Prospek::count();
        $totalNonProspek = NonProspek::count();
        $totalClosing = Closing::count();
        
        // Data untuk grafik bulanan (Prospek)
        $grafikProspek = [];
        for ($i = 1; $i <= 12; $i++) {
            $count = Prospek::whereMonth('tanggal_prospek', $i)
                            ->whereYear('tanggal_prospek', date('Y'))
                            ->count();
            $grafikProspek[] = $count;
        }
        
        // Data untuk grafik bulanan (Non Prospek)
        $grafikNonProspek = [];
        for ($i = 1; $i <= 12; $i++) {
            $count = NonProspek::whereMonth('tanggal_non_prospek', $i)
                              ->whereYear('tanggal_non_prospek', date('Y'))
                              ->count();
            $grafikNonProspek[] = $count;
        }
        
        // Data untuk grafik bulanan (Closing)
        $grafikClosing = [];
        for ($i = 1; $i <= 12; $i++) {
            $count = Closing::whereMonth('tanggal_pembelian', $i)
                           ->whereYear('tanggal_pembelian', date('Y'))
                           ->count();
            $grafikClosing[] = $count;
        }
        
        // Perusahaan terbaru
        $perusahaanTerbaru = Perusahaan::latest()->take(10)->get();
        
        return view('dashboard', compact(
            'totalPerusahaan',
            'totalProspek',
            'totalNonProspek',
            'totalClosing',
            'grafikProspek',
            'grafikNonProspek',
            'grafikClosing',
            'perusahaanTerbaru'
        ));
    }
}