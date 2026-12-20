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
            ['Paracetamol 500 mg',  'Analgesik',  4000,   100, false, 'landing-paracetamol.png',  'Strip 10 tablet. Penurun demam dan nyeri.'],
            ['Vitamin C 1000 mg',   'Vitamin',    139400, 50,  false, 'landing-vitamin-c.png',    'Botol 30 tablet. Menjaga daya tahan tubuh.'],
            ['Amoxicillin 500 mg',  'Antibiotik', 16500,  40,  true,  'landing-amoxicillin.png',  'Strip 10 kapsul. Antibiotik infeksi, wajib resep dokter.'],
            ['Sirup Batuk Herbal',  'Herbal',     16000,  60,  false, 'landing-cough-syrup.png',  'Botol 100 ml. Meredakan batuk berdahak.'],
            ['Ibuprofen 400 mg',    'Analgesik',  12000,  80,  false, 'landing-ibuprofen.png',    'Meredakan nyeri dan peradangan.'],
            ['Azithromycin 500 mg', 'Antibiotik', 45000,  40,  true,  'landing-azithromycin.png', 'Antibiotik infeksi saluran napas, wajib resep dokter.'],
        ];

        foreach ($medicines as [$name, $category, $price, $stock, $requiresPrescription, $image, $description]) {
            Medicine::updateOrCreate(
                ['name' => $name],
                [
                    'category' => $category,
                    'price' => $price,
                    'stock' => $stock,
                    'requires_prescription' => $requiresPrescription,
                    'image' => $image,
                    'description' => $description,
                ]
            );
        }
    }
}