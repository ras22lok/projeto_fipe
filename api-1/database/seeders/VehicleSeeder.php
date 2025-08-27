<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\brand;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $fiat = brand::where('name','Fiat')->first();
        $chevrolet = brand::where('name','Chevrolet')->first();

        Vehicle::updateOrCreate(
            ['cod' => '001', 'brand_id' => $fiat->id],
            ['model' => 'Uno', 'observation' => 'Carro popular']
        );

        Vehicle::updateOrCreate(
            ['cod' => '002', 'brand_id' => $chevrolet->id],
            ['model' => 'Onix', 'observation' => 'Hatch mais vendido']
        );
    }    
}
