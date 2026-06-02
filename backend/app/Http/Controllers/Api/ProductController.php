<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Support\Facades\Artisan;

class ProductController extends Controller
{
    public function index()
    {
        return ProductResource::collection(
            Product::orderBy('detalle')->get()
        );
    }

    /**
     * Repone el stock original corriendo el ProductSeeder (idempotente).
     * Permite al evaluador resetear el stock sin reiniciar Docker.
     */
    public function reseed()
    {
        Artisan::call('db:seed', [
            '--class' => 'ProductSeeder',
            '--force' => true,
        ]);

        return ProductResource::collection(
            Product::orderBy('detalle')->get()
        )->additional(['message' => 'Stock repuesto al valor original.']);
    }
}
