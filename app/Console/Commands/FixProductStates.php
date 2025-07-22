<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixProductStates extends Command
{
    protected $signature = 'products:fix-states';
    protected $description = 'Corregir estados de productos basado en su stock';

    public function handle()
    {
        $this->info('Verificando estados de productos...');

        // Productos con stock > 0 pero estado "Agotado"
        $productsWithStockButSoldOut = Product::where('stock', '>', 0)
            ->where('state', 2)
            ->get();

        if ($productsWithStockButSoldOut->count() > 0) {
            $this->warn("Encontrados {$productsWithStockButSoldOut->count()} productos con stock pero estado 'Agotado':");
            foreach ($productsWithStockButSoldOut as $product) {
                $this->line("- {$product->name} (Stock: {$product->stock}, Estado: {$product->state})");
            }

            if ($this->confirm('¿Deseas corregir estos productos?')) {
                DB::table('products')
                    ->where('stock', '>', 0)
                    ->where('state', 2)
                    ->update(['state' => 1]);
                $this->info('Productos corregidos exitosamente.');
            }
        } else {
            $this->info('No se encontraron productos con stock pero estado incorrecto.');
        }

        // Productos con stock 0 pero estado "Activo"
        $productsWithoutStockButActive = Product::where('stock', 0)
            ->where('state', 1)
            ->get();

        if ($productsWithoutStockButActive->count() > 0) {
            $this->warn("Encontrados {$productsWithoutStockButActive->count()} productos sin stock pero estado 'Activo':");
            foreach ($productsWithoutStockButActive as $product) {
                $this->line("- {$product->name} (Stock: {$product->stock}, Estado: {$product->state})");
            }

            if ($this->confirm('¿Deseas corregir estos productos?')) {
                DB::table('products')
                    ->where('stock', 0)
                    ->where('state', 1)
                    ->update(['state' => 2]);
                $this->info('Productos corregidos exitosamente.');
            }
        } else {
            $this->info('No se encontraron productos sin stock pero estado incorrecto.');
        }

        $this->info('Verificación completada.');
    }
}
