<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\PharmacyInfo;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@apotek.test']);
        $admin->forceFill([
            'name' => 'Admin Apotek',
            'password' => 'admin12345',
            'role' => 'admin',
        ])->save();

        PharmacyInfo::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'Apotek Karya Sehat',
                'history' => 'Melayani sejak 1999.',
                'vision' => 'We Serve With Love.',
                'address' => 'Isi alamat apotek',
                'opening_hours' => 'Isi jam buka',
                'whatsapp_number' => '6281200000000',
            ]
        );

        $medicines = [
            ['Paracetamol 500 mg', 'Analgesik', 8000, 100, false],
            ['Vitamin C 500 mg', 'Vitamin', 15000, 50, false],
            ['Amoxicillin 500 mg', 'Antibiotik', 12000, 40, true],
        ];

        foreach ($medicines as [$name, $category, $price, $stock, $resep]) {
            Medicine::firstOrCreate(
                ['name' => $name],
                [
                    'category' => $category,
                    'price' => $price,
                    'stock' => $stock,
                    'requires_prescription' => $resep,
                ]
            );
        }
    }
}