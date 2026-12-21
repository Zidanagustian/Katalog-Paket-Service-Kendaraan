<?php

namespace Database\Seeders;

use App\Models\ServicePackage;
use Illuminate\Database\Seeder;

class ServicePackageSeeder extends Seeder
{
    /**
     * Seed katalog paket servis kendaraan.
     */
    public function run(): void
    {
        $packages = [
            ['name' => 'Servis Ringan Motor', 'vehicle_type' => 'motor', 'price' => 75000],
            ['name' => 'Ganti Oli Motor', 'vehicle_type' => 'motor', 'price' => 55000],
            ['name' => 'Servis Berkala Mobil', 'vehicle_type' => 'mobil', 'price' => 350000],
            ['name' => 'Tune Up Mobil', 'vehicle_type' => 'mobil', 'price' => 500000],
            ['name' => 'Servis Rem Truk', 'vehicle_type' => 'truk', 'price' => 900000],
        ];

        foreach ($packages as $package) {
            // updateOrCreate agar seeder aman dijalankan ulang tanpa duplikat.
            ServicePackage::updateOrCreate(
                ['name' => $package['name']],
                $package
            );
        }
    }
}
