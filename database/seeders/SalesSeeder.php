<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\User;
use App\Models\Product;

class SalesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener usuarios y productos existentes
        $users = User::all();
        $products = Product::all();

        if ($users->isEmpty() || $products->isEmpty()) {
            $this->command->info('No hay usuarios o productos disponibles para crear ventas.');
            return;
        }

        // Crear algunas ventas de prueba
        $sales = [
            [
                'user_id' => $users->first()->id,
                'product_id' => $products->first()->id,
                'total_amount' => $products->first()->price,
                'points_earned' => $products->first()->points,
            ],
            [
                'user_id' => $users->first()->id,
                'product_id' => $products->skip(1)->first()->id ?? $products->first()->id,
                'total_amount' => ($products->skip(1)->first()->price ?? $products->first()->price) * 2,
                'points_earned' => ($products->skip(1)->first()->points ?? $products->first()->points) * 2,
            ],
        ];

        foreach ($sales as $saleData) {
            Sale::create($saleData);
        }

        $this->command->info('Ventas de prueba creadas exitosamente.');
    }
}
