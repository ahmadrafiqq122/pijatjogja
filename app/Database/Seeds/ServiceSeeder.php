<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Pijat Tradisional',
                'slug' => 'traditional-massage',
                'description' => 'Pijat tradisional dengan teknik klasik untuk relaksasi dan menghilangkan ketegangan otot di seluruh tubuh.',
                'benefits' => 'Mengurangi stress, meningkatkan sirkulasi darah, menghilangkan ketegangan otot, meningkatkan fleksibilitas.',
                'duration' => '60-120',
                'price' => 150000,
                'icon' => 'fas fa-spa',
                'display_order' => 1,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Pijat Refleksi',
                'slug' => 'pijat-refleksi',
                'description' => 'Pijat refleksi kaki dengan memijat titik-titik tertentu untuk menyeimbangkan energi tubuh.',
                'benefits' => 'Meningkatkan imunitas, meredakan nyeri, melancarkan peredaran darah, menyeimbangkan tubuh.',
                'duration' => '60',
                'price' => 100000,
                'icon' => 'fas fa-foot-prints',
                'display_order' => 2,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Totok Wajah',
                'slug' => 'totok-wajah',
                'description' => 'Perawatan wajah dengan teknik totok untuk meremajakan kulit dan menghilangkan kerutan.',
                'benefits' => 'Meremajakan kulit, menghilangkan kerutan, meningkatkan elastisitas kulit, cerah dan bercahaya.',
                'duration' => '45',
                'price' => 100000,
                'icon' => 'fas fa-face-smile',
                'display_order' => 3,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Pijat Lulur',
                'slug' => 'pijat-lulur',
                'description' => 'Pijat tradisional Jawa dengan menggunakan lulur untuk mengangkat sel-sel kulit mati.',
                'benefits' => 'Membersihkan kulit, menghaluskan tekstur kulit, meremajakan, meningkatkan sirkulasi.',
                'duration' => '90',
                'price' => 150000,
                'icon' => 'fas fa-droplet',
                'display_order' => 4,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Couple Massage',
                'slug' => 'couple-massage',
                'description' => 'Pijat berpasangan untuk dua orang dengan suasana romantis dan menenangkan.',
                'benefits' => 'Relaksasi bersama, meningkatkan intimitas, mengurangi stress bersama, quality time.',
                'duration' => '90',
                'price' => 250000,
                'icon' => 'fas fa-heart',
                'display_order' => 5,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Pregnant Massage',
                'slug' => 'pregnant-massage',
                'description' => 'Pijat khusus untuk ibu hamil dengan teknik aman dan menyamankan.',
                'benefits' => 'Mengurangi nyeri punggung, meningkatkan sirkulasi, mengurangi stress, menyiapkan persalinan.',
                'duration' => '60',
                'price' => 120000,
                'icon' => 'fas fa-heart-circle',
                'display_order' => 6,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Spa Ibu & Anak',
                'slug' => 'spa-ibu-dan-anak',
                'description' => 'Paket spa spesial untuk ibu dan anak dengan suasana menyenangkan dan aman.',
                'benefits' => 'Bonding time, relaksasi bersama, fun experience, terapi keluarga.',
                'duration' => '90',
                'price' => 180000,
                'icon' => 'fas fa-family',
                'display_order' => 7,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Pijat Bekam',
                'slug' => 'pijat-bekam',
                'description' => 'Terapi bekam tradisional untuk mengeluarkan racun dan meningkatkan kesehatan.',
                'benefits' => 'Mengeluarkan racun, meningkatkan imunitas, mengurangi nyeri, meningkatkan kesehatan.',
                'duration' => '90',
                'price' => 150000,
                'icon' => 'fas fa-prescription',
                'display_order' => 8,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('services')->insertBatch($data);
    }
}
