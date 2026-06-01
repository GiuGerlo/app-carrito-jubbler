<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    private const SCALE = 4;

    /**
     * Crea una venta a partir de un array de items [['product_id' => X, 'cantidad' => Y], ...].
     *
     * Hace todo en una transaccion con lock pesimista sobre los productos para evitar
     * race conditions cuando dos requests intentan comprar el mismo stock simultaneamente.
     */
    public function create(array $items): Sale
    {
        return DB::transaction(function () use ($items) {
            $ids = collect($items)->pluck('product_id')->unique()->values()->all();

            $products = Product::whereIn('id', $ids)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $linesToInsert = [];
            $totalNeto = '0';
            $totalIva = '0';

            foreach ($items as $row) {
                $productId = (int) $row['product_id'];
                $cantidad = (int) $row['cantidad'];
                $product = $products->get($productId);

                if ($product === null) {
                    throw ValidationException::withMessages([
                        'items' => "Producto {$productId} no existe.",
                    ]);
                }

                if ($product->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente para '{$product->detalle}' (disponible: {$product->stock}, pedido: {$cantidad}).",
                    ]);
                }

                $precio = (string) $product->precio_unitario;
                $iva = (string) $product->iva;

                $subtotalNeto = bcmul($precio, (string) $cantidad, self::SCALE);
                $ivaMonto = bcdiv(bcmul($subtotalNeto, $iva, self::SCALE), '100', self::SCALE);
                $subtotalTotal = bcadd($subtotalNeto, $ivaMonto, self::SCALE);

                $totalNeto = bcadd($totalNeto, $subtotalNeto, self::SCALE);
                $totalIva = bcadd($totalIva, $ivaMonto, self::SCALE);

                $linesToInsert[] = [
                    'product_id' => $product->id,
                    'codigo' => $product->codigo,
                    'detalle' => $product->detalle,
                    'precio_unitario' => $precio,
                    'iva' => $iva,
                    'cantidad' => $cantidad,
                    'subtotal_neto' => $this->fmt2($subtotalNeto),
                    'iva_monto' => $this->fmt2($ivaMonto),
                    'subtotal_total' => $this->fmt2($subtotalTotal),
                ];

                // Descontar stock
                $product->stock = $product->stock - $cantidad;
                $product->save();
            }

            $total = bcadd($totalNeto, $totalIva, self::SCALE);

            $sale = Sale::create([
                'status' => 'completed',
                'total_neto' => $this->fmt2($totalNeto),
                'total_iva' => $this->fmt2($totalIva),
                'total' => $this->fmt2($total),
            ]);

            $sale->items()->createMany($linesToInsert);

            return $sale->load('items');
        });
    }

    /**
     * Redondea a 2 decimales preservando precision BCMath.
     */
    private function fmt2(string $v): string
    {
        return bcadd($v, '0', 2);
    }
}
