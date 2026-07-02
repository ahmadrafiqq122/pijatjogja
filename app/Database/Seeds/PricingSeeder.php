<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PricingSeeder extends Seeder
{
    public function run()
    {
        $services = [1, 2, 3, 4, 5, 6, 7, 8]; // Service IDs

        $pricing = [];

        foreach ($services as $serviceId) {
            $pricing[] = [
                'service_id' => $serviceId,
                'package_name' => 'Paket 1 Jam',
                'duration' => '60 menit',
                'price' => 100000,
                'description' => 'Layanan standar untuk 1 jam',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $pricing[] = [
                'service_id' => $serviceId,
                'package_name' => 'Paket 90 Menit',
                'duration' => '90 menit',
                'price' => 150000,
                'description' => 'Layanan extended untuk 90 menit',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $pricing[] = [
                'service_id' => $serviceId,
                'package_name' => 'Paket 2 Jam',
                'duration' => '120 menit',
                'price' => 200000,
                'description' => 'Layanan premium untuk 2 jam relaksasi',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }

        // Add couple and family packages
        $pricing[] = [
            'service_id' => 5, // Couple Massage
            'package_name' => 'Paket Couple 90 Menit',
            'duration' => '90 menit',
            'price' => 250000,
            'description' => 'Untuk 2 orang, 90 menit',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $pricing[] = [
            'service_id' => 5, // Couple Massage
            'package_name' => 'Paket Couple 2 Jam',
            'duration' => '120 menit',
            'price' => 350000,
            'description' => 'Untuk 2 orang, 2 jam relaksasi penuh',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->table('pricing')->insertBatch($pricing);
    }
}
