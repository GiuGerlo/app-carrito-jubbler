<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codigo' => (int) $this->codigo,
            'detalle' => $this->detalle,
            'precio_unitario' => (string) $this->precio_unitario,
            'iva' => (string) $this->iva,
            'stock' => (int) $this->stock,
        ];
    }
}
