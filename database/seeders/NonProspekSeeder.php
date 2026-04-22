<?php

namespace Database\Seeders;

use App\Models\Perusahaan;
use App\Models\NonProspek;
use Illuminate\Database\Seeder;

class NonProspekSeeder extends Seeder
{
    public function run(): void
    {
        $perusahaanIds = Perusahaan::pluck('id')->toArray();
        
        $nonProspekData = [
            ['bulan' => 1, 'tahun' => 2026, 'count' => 3],
            ['bulan' => 2, 'tahun' => 2026, 'count' => 4],
            ['bulan' => 3, 'tahun' => 2026, 'count' => 2],
            ['bulan' => 4, 'tahun' => 2026, 'count' => 5],
            ['bulan' => 5, 'tahun' => 2026, 'count' => 3],
            ['bulan' => 6, 'tahun' => 2026, 'count' => 4],
            ['bulan' => 7, 'tahun' => 2026, 'count' => 2],
            ['bulan' => 8, 'tahun' => 2026, 'count' => 3],
            ['bulan' => 9, 'tahun' => 2026, 'count' => 4],
            ['bulan' => 10, 'tahun' => 2026, 'count' => 2],
            ['bulan' => 11, 'tahun' => 2026, 'count' => 3],
            ['bulan' => 12, 'tahun' => 2026, 'count' => 1],
        ];

        $alasanList = [
            'Budget perusahaan terbatas',
            'Tidak sesuai dengan kebutuhan',
            'Sudah bekerja sama dengan vendor lain',
            'Menunggu keputusan manajemen',
            'Produk tidak sesuai spesifikasi',
            'Harga terlalu mahal',
            'Proyek ditunda',
        ];

        foreach ($nonProspekData as $data) {
            for ($i = 0; $i < $data['count']; $i++) {
                $tanggal = date('Y-m-d', mktime(0, 0, 0, $data['bulan'], rand(1, 28), $data['tahun']));
                
                NonProspek::create([
                    'id_perusahaan' => $perusahaanIds[array_rand($perusahaanIds)],
                    'alasan' => $alasanList[array_rand($alasanList)],
                    'tanggal_non_prospek' => $tanggal
                ]);
            }
        }
    }
}