<?php

namespace App\Services;

use App\Models\Car;

class CarService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    
    }
    public function getAllCars(){
        return Car::orderby('brand','ASC')->get();
    }
    
}
