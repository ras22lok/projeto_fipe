<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        Brand::updateOrCreate(['name' => 'Fiat']);
        Brand::updateOrCreate(['name' => 'Chevrolet']);
        Brand::updateOrCreate(['name' => 'Volkswagen']);
    }
}
