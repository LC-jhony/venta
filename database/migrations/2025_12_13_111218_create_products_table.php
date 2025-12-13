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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->string('name');
            $table->string('sku')->unique()->nullable();
            $table->string('barcode')->unique()->nullable();

            // Precios
            $table->decimal('cost_price', 10, 2); // Precio de costo
            $table->unsignedBigInteger('profit_percentage_id'); // % de ganancia (usuario define)
            $table->foreign('profit_percentage_id')->references('id')->on('price_rules')->onDelete('cascade');
            $table->decimal('sale_price', 10, 2); // Precio de venta (calculado automáticamente)

            // Stock
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(0);
            $table->integer('max_stock')->nullable();

            // Información adicional
            $table->string('unit')->default('unidad');
            $table->string('brand')->nullable();
            $table->string('image')->nullable();

            // Control
            $table->boolean('status')->default(true);
            $table->boolean('featured')->default(false);
            $table->timestamps();
            $table->softDeletes();
            // Índices
            $table->index('category_id');
            $table->index('sku');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
