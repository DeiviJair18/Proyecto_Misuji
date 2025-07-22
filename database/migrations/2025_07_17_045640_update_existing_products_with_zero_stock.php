<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Actualizar todos los productos que tengan stock 0 para que su estado sea "Agotado" (2)
        DB::table('products')
            ->where('stock', 0)
            ->update(['state' => 2]);
    }

    public function down(): void
    {
        // No es necesario revertir esto ya que es una corrección de datos
    }
};
