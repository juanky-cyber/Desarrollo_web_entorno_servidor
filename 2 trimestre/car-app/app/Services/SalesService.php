<?php

namespace App\Services;

use App\Enums\Salestatus;
use App\Exceptions\CarSoldException;
use App\Exceptions\NotFoundSellException;
use App\Exceptions\statusIsNotCreatedException;
use App\Helpers\ApiResponse;
use App\Models\Sale;
use Symfony\Component\HttpFoundation\Response;

class SalesService
{
    public function getAllSales(){
        $sales = Sale::with('car')->get();
        return $sales;
    }

    public function createSale($values){
        $this->existSale($values['car_id']);
        $sale = new Sale();

        $sale->fill($values);
        $sale->status = Salestatus::CREATED;
        $sale->save();

        return $sale;

    }

    public function existSale($car_id){
        $exists = Sale :: where('car_id',$car_id)->exists();
        if ($exists){
            throw new CarSoldException("Ya existe una venta de ese coche{$car_id}", Response::HTTP_PRECONDITION_FAILED);
        }
    }

    public function findSale($sale_id){
        $exists = Sale::find($sale_id);
        if (!$exists){
            throw new NotFoundSellException("No existe una venta con ese id{$sale_id}", Response::HTTP_NOT_FOUND);
        }
        return $exists;
    }

    public function updateSale($values){
        $sale = $this->findSale($values->sale_id);
        
        if($sale->status !== Salestatus::CREATED){
            throw new statusIsNotCreatedException("El estado es distinto a created", Response::HTTP_PRECONDITION_FAILED);
        }

        $sale->status = $values['status'];
        $sale->save();

        return $sale;
        
    }

}

