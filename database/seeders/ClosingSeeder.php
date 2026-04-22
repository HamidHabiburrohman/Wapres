<?php

namespace Database\Seeders;

use App\Models\Perusahaan;
use App\Models\Closing;
use Illuminate\Database\Seeder;

class ClosingSeeder extends Seeder
{
    public function run(): void
    {
        $perusahaanIds = Perusahaan::pluck('id')->toArray();
        
        $closingData = [
            ['bulan' => 2, 'tahun' => 2026, 'count' => 1],
            ['bulan' => 3, 'tahun' => 2026, 'count' => 2],
            ['bulan' => 4, 'tahun' => 2026, 'count' => 1],
            ['bulan' => 6, 'tahun' => 2026, 'count' => 1],
            ['bulan' => 8, 'tahun' => 2026, 'count' => 2],
            ['bulan' => 9, 'tahun' => 2026, 'count' => 1],
            ['bulan' => 10, 'tahun' => 2026, 'count' => 1],
        ];

        $produkList = [
            'Mesin X-1000 Industrial',
            'Alat Lab PCR Series',
            'Software Management System',
            'Chemical Analyzer Pro',
            'Safety Equipment Package',
            'Maintenance Contract 1 Year',
            'Spare Parts Kit',
        ];

        foreach ($closingData as $data) {
            for ($i = 0; $i < $data['count']; $i++) {
                $tanggalBeli = date('Y-m-d', mktime(0, 0, 0, $data['bulan'], rand(1, 28), $data['tahun']));
                $tanggalKirim = date('Y-m-d', strtotime($tanggalBeli . ' + ' . rand(3, 14) . ' days'));
                
                Closing::create([
                    'id_perusahaan' => $perusahaanIds[array_rand($perusahaanIds)],
                    'produk_dibeli' => $produkList[array_rand($produkList)],
                    'tanggal_pembelian' => $tanggalBeli,
                    'tanggal_pengiriman' => $tanggalKirim
                ]);
            }
        }
    }
}