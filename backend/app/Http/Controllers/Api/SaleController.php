<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSaleRequest;
use App\Http\Resources\SaleListResource;
use App\Http\Resources\SaleResource;
use App\Models\Sale;
use App\Services\SaleService;

class SaleController extends Controller
{
    public function __construct(private SaleService $sales) {}

    public function index()
    {
        $sales = Sale::withCount('items')->latest()->get();

        return SaleListResource::collection($sales);
    }

    public function store(StoreSaleRequest $request)
    {
        $sale = $this->sales->create($request->validated()['items']);

        return (new SaleResource($sale))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Sale $sale)
    {
        return new SaleResource($sale->load('items'));
    }
}
