<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProspekController;
use App\Http\Controllers\NonProspekController;
use App\Http\Controllers\ClosingController;
use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Resource Perusahaan
    Route::resource('perusahaan', PerusahaanController::class);
    
    // Status routes
    Route::post('/perusahaan/{perusahaan}/set-status', [PerusahaanController::class, 'setStatus'])->name('perusahaan.setStatus');
    
    // Laporan routes
    Route::post('/perusahaan/{perusahaan}/laporan', [LaporanController::class, 'store'])->name('laporan.store');
    Route::delete('/laporan/{laporan}', [LaporanController::class, 'destroy'])->name('laporan.destroy');
    
    // Halaman input status
    Route::get('/input-prospek', function () {
        $perusahaans = App\Models\Perusahaan::doesntHave('prospek')->doesntHave('nonProspek')->doesntHave('closing')->get();
        $prospekData = App\Models\Prospek::with('perusahaan')->latest()->get();
        return view('input.prospek', compact('perusahaans', 'prospekData'));
    })->name('input.prospek');
    
    Route::get('/input-non-prospek', function () {
        $perusahaans = App\Models\Perusahaan::doesntHave('prospek')->doesntHave('nonProspek')->doesntHave('closing')->get();
        $nonProspekData = App\Models\NonProspek::with('perusahaan')->latest()->get();
        return view('input.non_prospek', compact('perusahaans', 'nonProspekData'));
    })->name('input.nonprospek');
    
    Route::get('/input-closing', function () {
        $perusahaans = App\Models\Perusahaan::doesntHave('closing')->get();
        $closingData = App\Models\Closing::with('perusahaan')->latest()->get();
        return view('input.closing', compact('perusahaans', 'closingData'));
    })->name('input.closing');
    
    // Routes untuk input status
    Route::post('/prospek', [ProspekController::class, 'store'])->name('prospek.store');
    Route::delete('/prospek/{prospek}', [ProspekController::class, 'destroy'])->name('prospek.destroy');
    
    Route::post('/non-prospek', [NonProspekController::class, 'store'])->name('nonprospek.store');
    Route::delete('/non-prospek/{nonProspek}', [NonProspekController::class, 'destroy'])->name('nonprospek.destroy');
    
    Route::post('/closing', [ClosingController::class, 'store'])->name('closing.store');
    Route::delete('/closing/{closing}', [ClosingController::class, 'destroy'])->name('closing.destroy');
    
    // Routes untuk cetak PDF
    Route::get('/pdf/perusahaan', [PdfController::class, 'allPerusahaan'])->name('pdf.perusahaan');
    Route::get('/pdf/prospek', [PdfController::class, 'prospek'])->name('pdf.prospek');
    Route::get('/pdf/non-prospek', [PdfController::class, 'nonProspek'])->name('pdf.nonprospek');
    Route::get('/pdf/closing', [PdfController::class, 'closing'])->name('pdf.closing');
    Route::get('/pdf/perusahaan/{perusahaan}', [PdfController::class, 'singlePerusahaan'])->name('pdf.single');
});