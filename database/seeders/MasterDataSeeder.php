<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Data Dummy Destinasi Wisata
        $destinasiData = [
            [
                'nama_destinasi' => 'Celosia',
                'lokasi'         => 'Semarang',
                'htm_per_orang'  => 35000,
            ],
            [
                'nama_destinasi' => 'Muncul Fun Tubing',
                'lokasi'         => 'Semarang',
                'htm_per_orang'  => 50000,
            ],
            [
                'nama_destinasi' => 'Tropikana Waterpark',
                'lokasi'         => 'Cirebon',
                'htm_per_orang'  => 50000,
            ],
        ];

        foreach ($destinasiData as $item) {
            DB::table('destinasi')->updateOrInsert(
                [
                    'nama_destinasi' => $item['nama_destinasi'],
                    'lokasi'         => $item['lokasi'],
                ],
                [
                    'uuid'           => (string) Str::uuid(),
                    'htm_per_orang'  => $item['htm_per_orang'],
                    'keterangan'     => null,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]
            );
        }

        // 2. Data Dummy Jenis Armada
        $armadaData = [
            [
                'jenis_armada'     => 'Big Bus',
                'nama_po'          => 'PO Pangeran',
                'kapasitas'        => 50,
                'rute_tujuan'      => 'Luar Kota (Dekat)',
                'is_include_solar' => 'ya',
                'harga_sewa'       => 4000000,
            ],
            [
                'jenis_armada'     => 'Medium Bus',
                'nama_po'          => 'PO Pandawa',
                'kapasitas'        => 35,
                'rute_tujuan'      => 'Luar Kota (Jauh)',
                'is_include_solar' => 'ya',
                'harga_sewa'       => 4000000,
            ],
            [
                'jenis_armada'     => 'Medium Bus',
                'nama_po'          => 'PO Lucky Trans',
                'kapasitas'        => 35,
                'rute_tujuan'      => 'Luar Kota (Dekat)',
                'is_include_solar' => 'ya',
                'harga_sewa'       => 3000000,
            ],
            [
                'jenis_armada'     => 'Big Bus',
                'nama_po'          => 'PO Naryama Trans',
                'kapasitas'        => 50,
                'rute_tujuan'      => 'Luar Kota (Jauh)',
                'is_include_solar' => 'ya',
                'harga_sewa'       => 4500000,
            ],
        ];

        foreach ($armadaData as $item) {
            DB::table('armada')->updateOrInsert(
                [
                    'jenis_armada' => $item['jenis_armada'],
                    'nama_po'      => $item['nama_po'],
                    'kapasitas'    => $item['kapasitas'],
                    'rute_tujuan'  => $item['rute_tujuan'],
                ],
                [
                    'uuid'             => (string) Str::uuid(),
                    'is_include_solar' => $item['is_include_solar'],
                    'harga_sewa'       => $item['harga_sewa'],
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]
            );
        }
        // 3. Data Dummy Tarif Rute Tol
        $ruteTolData = [
            [
                'nama_rute'   => 'Pemalang - Bawen',
                'tarif_total' => 450000, // 450k
            ],
            [
                'nama_rute'   => 'Pemalang - Cirebon',
                'tarif_total' => 450000, // 450k
            ],
            [
                'nama_rute'   => 'Pemalang - Yogya',
                'tarif_total' => 700000, // 700k
            ],
        ];

        foreach ($ruteTolData as $item) {
            DB::table('rute_tol')->updateOrInsert(
                [
                    'nama_rute'   => $item['nama_rute'],
                ],
                [
                    'uuid'        => (string) Str::uuid(),
                    'tarif_total' => $item['tarif_total'],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]
            );
        }
    }
}
