<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Primero actualizar los datos existentes
        DB::table('products')->where('state', 'Activo')->update(['state' => '1']);
        DB::table('products')->where('state', 'Inactivo')->update(['state' => '2']);
        DB::table('products')->where('state', 'Agotado')->update(['state' => '2']);
        DB::table('products')->where('state', 'Otro')->update(['state' => '3']);
        
        // Actualizar cualquier otro valor a 'Otro' (3)
        DB::table('products')
            ->whereNotIn('state', ['1', '2', '3'])
            ->update(['state' => '3']);

        // Ahora cambiar el tipo de columna
        Schema::table('products', function (Blueprint $table) {
            $table->integer('state')->default(1)->change();
        });
    }

    public function down(): void
    {
        // Cambiar de vuelta a string
        Schema::table('products', function (Blueprint $table) {
            $table->string('state', 50)->nullable()->change();
        });

        // Actualizar los datos de vuelta
        DB::table('products')->where('state', '1')->update(['state' => 'Activo']);
        DB::table('products')->where('state', '2')->update(['state' => 'Inactivo']);
        DB::table('products')->where('state', '3')->update(['state' => 'Otro']);
    }
};
