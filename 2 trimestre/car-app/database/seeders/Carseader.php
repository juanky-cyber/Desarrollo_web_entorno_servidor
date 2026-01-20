<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Carseader extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Car::create([
            'license'=> '1234LGX',
            'modelo' => 'punto',
            'brand' => 'Fiat',
            'used' => false
        ]);
        car::create([
            'license'=> '1234LGX',
            'modelo' => 'aventador',
            'brand' => 'lamborghini',
            'used' => false
        ]);
        car::create([
            'license'=> '1234LGX',
            'modelo' => 'sandero',
            'brand' => 'Dacia',
            'used' => true
        ]);
        car::create([
            'license'=> '1241ñkf',
            'modelo' => 'leon',
            'brand' => 'seat',
            'used' => true
        ]);
        car::create([
            'license'=> '1241ñkf',
            'modelo' => 'leon',
            'brand' => 'seat',
            'used' => true
        ]);
        car::create([
            'license'=> '1224tkf',
            'modelo' => 'ibiza',
            'brand' => 'seat',
            'used' => true
        ]);
    }
}
