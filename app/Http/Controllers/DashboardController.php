<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\Prospek;
use App\Models\NonProspek;
use App\Models\Closing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPerusahaan = Perusahaan::count();
        $totalProspek = Prospek::count();
        $totalNonProspek = NonProspek::count();
        $totalClosing = Closing::count();
        
        $grafikProspek = [];
        $grafikNonProspek = [];
        $grafikClosing = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $grafikProspek[] = Prospek::whereMonth('tanggal_prospek', $i)
                ->whereYear('tanggal_prospek', date('Y'))
                ->count();
            
            $grafikNonProspek[] = NonProspek::whereMonth('tanggal_non_prospek', $i)
                ->whereYear('tanggal_non_prospek', date('Y'))
                ->count();
            
            $grafikClosing[] = Closing::whereMonth('tanggal_pembelian', $i)
                ->whereYear('tanggal_pembelian', date('Y'))
                ->count();
        }
        
        $perusahaanTerbaru = Perusahaan::latest()->take(10)->get();
        
        return view('dashboard', [
            'totalPerusahaan' => $totalPerusahaan,
            'totalProspek' => $totalProspek,
            'totalNonProspek' => $totalNonProspek,
            'totalClosing' => $totalClosing,
            'grafikProspek' => $grafikProspek,
            'grafikNonProspek' => $grafikNonProspek,
            'grafikClosing' => $grafikClosing,
            'perusahaanTerbaru' => $perusahaanTerbaru
        ]);
    }
}