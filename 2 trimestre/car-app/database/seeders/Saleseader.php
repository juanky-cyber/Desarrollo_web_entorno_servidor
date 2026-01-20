<?php

namespace Database\Seeders;

use App\Enums\Salestatus;
use App\Models\Sale;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Saleseader extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sale::create([
            'status' => Salestatus:: CREATED, 
            'amount' => 40.30,
            'sale_date' => '2026-04-12',
            'seller_id' => 1,
            'client_id' => 4,
            'car_id' => 1
        ]);
        Sale::create([
            'status' => Salestatus:: PAID,
            'amount' =>90.70,
            'sale_date' =>'2026-12-12',
            'seller_id' => 2,
            'client_id' => 5,
            'car_id' => 2
        ]);
        Sale::create([
            'status' => Salestatus:: CANCELLED,
            'amount' => 50.30,
            'sale_date' =>'2026-12-11',
            'seller_id' =>3,
            'client_id' => 6,
            'car_id' => 3
        ]);
        Sale::create([
            'status' => Salestatus:: CREATED,
            'amount' => 50.30,
            'sale_date' =>'2026-11-11',
            'seller_id' =>1,
            'client_id' => 2,
            'car_id' => 4
        ]);
    }
}
