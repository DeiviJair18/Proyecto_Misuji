<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Actualizar productos que tienen stock > 0 pero estado "Agotado" (2) a "Activo" (1)
        DB::table('products')
            ->where('stock', '>', 0)
            ->where('state', 2)
            ->update(['state' => 1]);
            
        // Actualizar productos que tienen stock 0 pero estado "Activo" (1) a "Agotado" (2)
        DB::table('products')
            ->where('stock', 0)
            ->where('state', 1)
            ->update(['state' => 2]);
    }

    public function down(): void
    {
        // No es necesario revertir esto ya que es una corrección de datos
    }
};
