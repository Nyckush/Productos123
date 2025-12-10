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
        Schema::create('productos', function (Blueprint $table) {
           $table->id('id_producto');
            
            // Categoría (select)
            $table->enum('categoria', ['Galletas', 'Limpieza', 'Lacteos', 'Alimento', 'Bebidas']);

            // Descripción (nombre, marca, cantidad)
            $table->string('descripcion');

            // Costo unitario
            $table->decimal('costo_unitario', 10, 2);

              // precio
            $table->decimal('precio', 10, 2);


            // Stock
            $table->integer('stock')->default(0);

            // Fecha de vencimiento (opcional)
            $table->date('vto')->nullable();

            // Código de barra (opcional)
            $table->string('codigo_barra')->nullable()->unique();

            // Foto (ruta o URL opcional)
            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
