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
        Schema::create('ventas', function (Blueprint $table) {
           
            $table->id('id_venta');
            
            // Fecha y hora de la venta
            $table->dateTime('fecha_venta')->default(now());
            
            // Total de la venta
            $table->decimal('total', 12, 2);
            
            // Método de pago
            $table->enum('metodo_pago', ['Efectivo', 'Transferencia'])->default('Efectivo');
            
            // Estado de la venta
            $table->enum('estado', ['Completada', 'Cancelada', 'Pendiente'])->default('Completada');
            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};