<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
{
    /**
     * Formato pensado como nota de venta lista para grabar en un ERP externo.
     * Incluye totales globales y IVA discriminado por alicuota.
     */
    public function toArray(Request $request): array
    {
        $items = $this->items->map(fn ($it) => [
            'codigo' => (int) $it->codigo,
            'detalle' => $it->detalle,
            'cantidad' => (int) $it->cantidad,
            'precio_unitario_neto' => (string) $it->precio_unitario,
            'iva_porcentaje' => (string) $it->iva,
            'subtotal_neto' => (string) $it->subtotal_neto,
            'iva_monto' => (string) $it->iva_monto,
            'subtotal_total' => (string) $it->subtotal_total,
        ]);

        // IVA por alicuota: agrupa el iva_monto por porcentaje (21.00 => "...", 13.00 => "...")
        $ivaPorAlicuota = $this->items
            ->groupBy(fn ($it) => (string) $it->iva)
            ->map(fn ($group) => (string) $group->sum(fn ($it) => (float) $it->iva_monto))
            ->map(fn ($v) => number_format((float) $v, 2, '.', ''));

        return [
            'id' => $this->id,
            'fecha' => $this->created_at?->toIso8601String(),
            'status' => $this->status,
            'items' => $items,
            'totales' => [
                'neto' => (string) $this->total_neto,
                'iva' => (string) $this->total_iva,
                'total' => (string) $this->total,
                'iva_por_alicuota' => $ivaPorAlicuota,
            ],
        ];
    }
}
