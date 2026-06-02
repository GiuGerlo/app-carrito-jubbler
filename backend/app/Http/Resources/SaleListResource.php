<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleListResource extends JsonResource
{
    /**
     * Versión liviana para el listado de ventas (sin el detalle de items).
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'fecha' => $this->created_at?->toIso8601String(),
            'status' => $this->status,
            'cantidad_items' => $this->items_count ?? $this->items->count(),
            'total' => (string) $this->total,
        ];
    }
}
