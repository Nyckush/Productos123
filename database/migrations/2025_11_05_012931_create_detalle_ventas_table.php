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
        Schema::create('detalle_ventas', function (Blueprint $table) {
            $table->id('id_detalle');
            
            // Claves foráneas
            $table->foreignId('id_venta')->constrained('ventas', 'id_venta');
            $table->foreignId('id_producto')->constrained('productos', 'id_producto');
            
            // Cantidad del producto vendido
            $table->integer('cantidad');
            
            // Precio unitario al momento de la venta (para mantener histórico)
            $table->decimal('precio_unitario', 10, 2);
            
            // Subtotal (cantidad * precio_unitario)
            $table->decimal('subtotal', 12, 2);
            
            $table->timestamps();
            
            // Índices
            $table->index('id_venta');
            $table->index('id_producto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_ventas');
    }
};