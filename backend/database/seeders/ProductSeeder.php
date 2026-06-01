<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Datos crudos tal como vienen del enunciado.
     * Tipos mezclados intencionalmente (precio con coma, stocks como string, etc).
     * La normalizacion se hace abajo en run().
     */
    private array $raw = [
        [
            'codigo' => 324,
            'detalle' => 'Manzanas',
            'precio_unitario' => 500.25,
            'iva' => 21,
            'stock' => 45,
        ],
        [
            'codigo' => 637,
            'detalle' => 'Naranjas',
            'precio_unitario' => '334.336',
            'iva' => 13,
            'stock' => '14',
        ],
        [
            'codigo' => 711,
            'detalle' => 'Peras',
            'precio_unitario' => '147,10',   // coma decimal
            'iva' => 21,
            'stock' => '31.0',
        ],
    ];

    public function run(): void
    {
        foreach ($this->raw as $row) {
            Product::updateOrCreate(
                ['codigo' => (int) $row['codigo']],
                [
                    'detalle' => trim($row['detalle']),
                    'precio_unitario' => $this->normalizePrice($row['precio_unitario']),
                    'iva' => $this->normalizeIva($row['iva']),
                    'stock' => $this->normalizeStock($row['stock']),
                ],
            );
        }
    }

    /**
     * Convierte cualquier representacion de precio a string decimal con 4 lugares.
     * Acepta: float (500.25), string con punto ("334.336"), string con coma ("147,10").
     */
    private function normalizePrice(mixed $v): string
    {
        $s = str_replace(',', '.', (string) $v);
        return number_format((float) $s, 4, '.', '');
    }

    /**
     * IVA siempre como porcentaje con 2 decimales: 21 -> "21.00", 13 -> "13.00".
     */
    private function normalizeIva(mixed $v): string
    {
        return number_format((float) $v, 2, '.', '');
    }

    /**
     * Stock como entero. "31.0" -> 31, "14" -> 14, 45 -> 45.
     */
    private function normalizeStock(mixed $v): int
    {
        return (int) floor((float) str_replace(',', '.', (string) $v));
    }
}
