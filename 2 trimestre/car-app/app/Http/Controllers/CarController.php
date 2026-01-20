<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Services\CarService;
use Illuminate\Http\Request;

class CarController extends Controller
{
    protected $carService;

    public function __construct(CarService $carService){

        $this->carService = $carService;
    }
    

    public function getAllCars(){
        return ApiResponse::success($this->carService->getAllCars(),"yee");
    }

    }

