<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            'Samsung',
            'Apple',
            'Sony',
            'LG',
            'Lenovo',
            'ASUS',
            'HP',
            'Dell',
            'Acer',
            'MSI',
            'Logitech',
            'Xiaomi',
            'Huawei',
            'JBL',
            'Philips',
            'Canon',
            'Nikon',
            'Kingston',
            'Corsair',
            'Razer',
        ];

        foreach ($brands as $brand) {
            DB::table('brands')->updateOrInsert(
                ['name' => $brand],
                [
                    'slug' => Str::slug($brand),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
