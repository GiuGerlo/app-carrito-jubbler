<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'codigo',
        'detalle',
        'precio_unitario',
        'iva',
        'stock',
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:4',
        'iva' => 'decimal:2',
        'stock' => 'integer',
        'codigo' => 'integer',
    ];

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
