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
        Schema::create('price_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Margen de ganancia (%)
            $table->decimal('profit_margin', 5, 2);
            // Rango de costo al que aplica la regla
            $table->decimal('min_cost', 10, 2)->nullable();
            $table->decimal('max_cost', 10, 2)->nullable();
            // Flags de control
            $table->boolean('is_default')->default(false);
            $table->boolean('status')->default(true);
            $table->timestamps();
            // Índices estratégicos
            $table->index(['status', 'is_default']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_rules');
    }
};
