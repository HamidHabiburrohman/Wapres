<?php

namespace Database\Seeders;

use App\Models\Perusahaan;
use App\Models\Prospek;
use Illuminate\Database\Seeder;

class ProspekSeeder extends Seeder
{
    public function run(): void
    {
        $perusahaanIds = Perusahaan::pluck('id')->toArray();
        
        $prospekData = [
            ['bulan' => 1, 'tahun' => 2026, 'count' => 5],
            ['bulan' => 2, 'tahun' => 2026, 'count' => 8],
            ['bulan' => 3, 'tahun' => 2026, 'count' => 12],
            ['bulan' => 4, 'tahun' => 2026, 'count' => 7],
            ['bulan' => 5, 'tahun' => 2026, 'count' => 10],
            ['bulan' => 6, 'tahun' => 2026, 'count' => 6],
            ['bulan' => 7, 'tahun' => 2026, 'count' => 4],
            ['bulan' => 8, 'tahun' => 2026, 'count' => 9],
            ['bulan' => 9, 'tahun' => 2026, 'count' => 11],
            ['bulan' => 10, 'tahun' => 2026, 'count' => 7],
            ['bulan' => 11, 'tahun' => 2026, 'count' => 5],
            ['bulan' => 12, 'tahun' => 2026, 'count' => 3],
        ];

        foreach ($prospekData as $data) {
            for ($i = 0; $i < $data['count']; $i++) {
                $tanggal = date('Y-m-d', mktime(0, 0, 0, $data['bulan'], rand(1, 28), $data['tahun']));
                
                Prospek::create([
                    'id_perusahaan' => $perusahaanIds[array_rand($perusahaanIds)],
                    'keterangan' => 'Prospek dari kegiatan marketing bulan ' . $data['bulan'],
                    'tanggal_prospek' => $tanggal
                ]);
            }
        }
    }
}