<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\CreateSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Services\SalesService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SaleController extends Controller
{
    
    protected $saleService;

    public function __construct(SalesService $saleService){

        $this->saleService = $saleService;
    }

    public function getAllSales(){
        return ApiResponse::success($this->saleService->getAllSales(),"yee,como vamos");
    }

    public function createSale(CreateSaleRequest $request){
        $values = $request->all();
        $sale = $this->saleService->createSale($values);
        return ApiResponse::success($sale, "sale created", Response::HTTP_CREATED);
    }

    public function updateStatus(UpdateSaleRequest $request){   
        $update = $this->saleService->updateSale($request);
        return ApiResponse::success($update, "estado actualizado", Response::HTTP_OK);
    }
}


