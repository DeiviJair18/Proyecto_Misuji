<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WelcomeController extends Controller
{
    public function index()
    {
        // Obtener productos más vendidos basado en puntos (productos con más puntos = más populares)
        $bestsellers = Product::where('state', 'Activo')
            ->orderBy('points', 'desc')
            ->limit(8)
            ->get();

        // Si no hay productos activos, obtener los más recientes
        if ($bestsellers->isEmpty()) {
            $bestsellers = Product::latest()
                ->limit(8)
                ->get();
        }

        // Obtener productos con más puntos (serán los que tienen MiCoins)
        $featuredProducts = Product::where('state', 'Activo')
            ->where('points', '>=', 100) // Productos con muchos puntos
            ->orderBy('points', 'desc')
            ->limit(4)
            ->get();

        // Si no hay productos destacados, obtener algunos aleatorios
        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::inRandomOrder()
                ->limit(4)
                ->get();
        }

        // Agregar propiedades ficticias para la interfaz
        $bestsellers = $bestsellers->map(function ($product) {
            $product->is_best_seller = $product->points >= 50; // Productos con 50+ puntos son bestsellers
            $product->has_micoins = $product->points >= 100; // Productos con 100+ puntos tienen MiCoins
            $product->stock = $product->stock ?? rand(5, 25); // Stock aleatorio si no existe
            return $product;
        });

        $featuredProducts = $featuredProducts->map(function ($product) {
            $product->is_best_seller = $product->points >= 50;
            $product->has_micoins = $product->points >= 100;
            $product->stock = $product->stock ?? rand(5, 25);
            return $product;
        });

        return Inertia::render('Welcome', [
            'bestsellers' => $bestsellers,
            'featuredProducts' => $featuredProducts,
        ]);
    }
}
