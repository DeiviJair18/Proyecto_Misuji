<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mi_coins_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2); // Cantidad de MiCoins ganados o usados
            $table->string('transaction_type', 50); // Tipo de transacción (ej. 'compra', 'subasta', 'descuento')
            $table->text('description')->nullable(); // Descripción de la transacción
            $table->timestamps();

            // Índices
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mi_coins_transactions');
    }
};
