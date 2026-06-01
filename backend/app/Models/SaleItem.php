<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'codigo',
        'detalle',
        'precio_unitario',
        'iva',
        'cantidad',
        'subtotal_neto',
        'iva_monto',
        'subtotal_total',
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:4',
        'iva' => 'decimal:2',
        'cantidad' => 'integer',
        'subtotal_neto' => 'decimal:2',
        'iva_monto' => 'decimal:2',
        'subtotal_total' => 'decimal:2',
        'codigo' => 'integer',
    ];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
