<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;

class ProductTagDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Ejemplo: Asignar la categoría "One Piece" y etiquetas "Batalla" y "Articulado" al primer producto
        $product = Product::first();
        $category = Category::where('name', 'One Piece')->first();
        $tags = Tag::whereIn('name', ['Batalla', 'Articulado'])->pluck('id')->toArray();

        if ($product && $category && count($tags) > 0) {
            $product->category_id = $category->id;
            $product->save();
            $product->tags()->sync($tags);
        }
    }
}
