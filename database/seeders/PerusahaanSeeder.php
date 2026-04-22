<?php

namespace Database\Seeders;

use App\Models\Perusahaan;
use Illuminate\Database\Seeder;

class PerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        $perusahaans = [
            [
                'nama_perusahaan' => 'PT. Admin Indonesia',
                'no_tlp' => '021-5551234',
                'alamat' => 'Jl. Sudirman No. 123, Jakarta',
                'kategori' => 'Admin',
                'gmaps_url' => 'https://maps.google.com/?q=Jakarta'
            ],
            [
                'nama_perusahaan' => 'PT. Tambang Jaya',
                'no_tlp' => '022-5555678',
                'alamat' => 'Jl. Tambang Raya No. 45, Bandung',
                'kategori' => 'Pertambangan',
                'gmaps_url' => 'https://maps.google.com/?q=Bandung'
            ],
            [
                'nama_perusahaan' => 'PT. Plastik Nusantara',
                'no_tlp' => '031-5559012',
                'alamat' => 'Jl. Industri No. 78, Surabaya',
                'kategori' => 'Plastik',
                'gmaps_url' => 'https://maps.google.com/?q=Surabaya'
            ],
            [
                'nama_perusahaan' => 'CV. Karya Mandiri',
                'no_tlp' => '021-5553456',
                'alamat' => 'Jl. Gatot Subroto No. 90, Jakarta',
                'kategori' => 'Admin',
                'gmaps_url' => null
            ],
            [
                'nama_perusahaan' => 'PT. Mineral Alam',
                'no_tlp' => '022-5557890',
                'alamat' => 'Jl. Raya Tambang No. 12, Bandung',
                'kategori' => 'Pertambangan',
                'gmaps_url' => null
            ],
            [
                'nama_perusahaan' => 'PT. Olefin Cemerlang',
                'no_tlp' => '031-5552345',
                'alamat' => 'Jl. Raya Plastik No. 34, Surabaya',
                'kategori' => 'Plastik',
                'gmaps_url' => null
            ],
            [
                'nama_perusahaan' => 'PT. Sumber Makmur',
                'no_tlp' => '021-5556789',
                'alamat' => 'Jl. Thamrin No. 89, Jakarta',
                'kategori' => 'Admin',
                'gmaps_url' => null
            ],
            [
                'nama_perusahaan' => 'PT. Batubara Prima',
                'no_tlp' => '022-5554321',
                'alamat' => 'Jl. Tambang No. 7, Bandung',
                'kategori' => 'Pertambangan',
                'gmaps_url' => null
            ],
        ];

        foreach ($perusahaans as $data) {
            Perusahaan::create($data);
        }
    }
}