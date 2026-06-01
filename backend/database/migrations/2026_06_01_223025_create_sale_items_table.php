<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();

            // Snapshot del producto al momento de la venta (para historico/ERP)
            $table->unsignedInteger('codigo');
            $table->string('detalle', 150);
            $table->decimal('precio_unitario', 12, 4);   // neto snapshot
            $table->decimal('iva', 5, 2);                // % snapshot

            $table->unsignedInteger('cantidad');
            $table->decimal('subtotal_neto', 12, 2);     // precio_unitario * cantidad
            $table->decimal('iva_monto', 12, 2);         // subtotal_neto * iva/100
            $table->decimal('subtotal_total', 12, 2);    // subtotal_neto + iva_monto

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
