<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ServiceAreaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Malioboro',
                'slug' => 'malioboro',
                'description' => 'Area Malioboro - jantung wisata Yogyakarta dengan banyak hotel dan penginapan kelas atas.',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Sleman',
                'slug' => 'sleman',
                'description' => 'Area Sleman mencakup wilayah utara Yogyakarta dengan banyak resort dan villa premium.',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Bantul',
                'slug' => 'bantul',
                'description' => 'Area Bantul di selatan Yogyakarta dengan pantai dan villa resort populer.',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Seturan',
                'slug' => 'seturan',
                'description' => 'Kawasan Seturan dengan apartemen dan hunian modern di pusat kota.',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Condongcatur',
                'slug' => 'condongcatur',
                'description' => 'Area Condongcatur dengan banyak universitas, mahasiswa, dan penginapan budget.',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Depok',
                'slug' => 'depok',
                'description' => 'Kawasan Depok dengan banyak toko, cafe, dan pusat perbelanjaan modern.',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Kotagede',
                'slug' => 'kotagede',
                'description' => 'Area Kotagede - pusat kerajinan batik dengan karakter budaya kuat.',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Kulon Progo',
                'slug' => 'kulon-progo',
                'description' => 'Kabupaten Kulon Progo dengan destinasi wisata pantai dan pegunungan.',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Gunungkidul',
                'slug' => 'gunungkidul',
                'description' => 'Kabupaten Gunungkidul dengan pantai indah dan destinasi wisata alternatif.',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('service_areas')->insertBatch($data);
    }
}
