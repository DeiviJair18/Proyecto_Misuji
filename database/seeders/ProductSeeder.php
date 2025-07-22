<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Figura Rem - Re:Zero',
                'description' => 'Hermosa figura de Rem en su traje de sirvienta, edición limitada importada desde Japón. Altura: 25cm, material PVC de alta calidad.',
                'price' => 299.99,
                'size' => '25 cm',
                'state' => 'Activo',
                'points' => 150,
                'stock' => 15,
                'image_url' => 'imagenes_Misuji/rem_figure.jpg'
            ],
            [
                'name' => 'Figura Marin Kitagawa - My Dress-Up Darling',
                'description' => 'Figura oficial de Marin Kitagawa en cosplay de Shizuku-tan. Incluye base especial y accesorios adicionales.',
                'price' => 249.99,
                'size' => '22 cm',
                'state' => 'Activo',
                'points' => 120,
                'stock' => 8,
                'image_url' => 'imagenes_Misuji/marin_figure.jpg'
            ],
            [
                'name' => 'Figura Zero Two - Darling in the Franxx',
                'description' => 'Figura de Zero Two en su traje de piloto, con detalles metálicos y efectos especiales. Edición coleccionista.',
                'price' => 399.99,
                'size' => '28 cm',
                'state' => 'Activo',
                'points' => 200,
                'stock' => 5,
                'image_url' => 'imagenes_Misuji/zerotwo_figure.jpg'
            ],
            [
                'name' => 'Figura Mikasa Ackerman - Attack on Titan',
                'description' => 'Figura de Mikasa con su equipo de maniobras 3D, pose dinámica y base temática.',
                'price' => 179.99,
                'size' => '20 cm',
                'state' => 'Activo',
                'points' => 90,
                'stock' => 12,
                'image_url' => 'imagenes_Misuji/mikasa_figure.jpg'
            ],
            [
                'name' => 'Figura Nezuko Kamado - Demon Slayer',
                'description' => 'Adorable figura de Nezuko en su forma demoníaca, con efectos de bambú y detalles únicos.',
                'price' => 159.99,
                'size' => '18 cm',
                'state' => 'Activo',
                'points' => 80,
                'stock' => 20,
                'image_url' => 'imagenes_Misuji/nezuko_figure.jpg'
            ],
            [
                'name' => 'Figura Asuna Yuuki - Sword Art Online',
                'description' => 'Figura de Asuna con su espada Lambent Light, traje de caballero y efectos de luz.',
                'price' => 229.99,
                'size' => '24 cm',
                'state' => 'Activo',
                'points' => 110,
                'stock' => 10,
                'image_url' => 'imagenes_Misuji/asuna_figure.jpg'
            ],
            [
                'name' => 'Figura Miku Hatsune - Vocaloid',
                'description' => 'Figura oficial de Hatsune Miku en su traje característico, con base musical y efectos LED.',
                'price' => 349.99,
                'size' => '26 cm',
                'state' => 'Activo',
                'points' => 180,
                'stock' => 7,
                'image_url' => 'imagenes_Misuji/miku_figure.jpg'
            ],
            [
                'name' => 'Figura Tanjiro Kamado - Demon Slayer',
                'description' => 'Figura de Tanjiro con su espada Nichirin, pose de combate y efectos de respiración del agua.',
                'price' => 199.99,
                'size' => '23 cm',
                'state' => 'Activo',
                'points' => 100,
                'stock' => 14,
                'image_url' => 'imagenes_Misuji/tanjiro_figure.jpg'
            ],
            [
                'name' => 'Figura Yennefer - The Witcher',
                'description' => 'Figura de Yennefer de Vengerberg con su vestido negro y efectos mágicos. Edición limitada.',
                'price' => 279.99,
                'size' => '25 cm',
                'state' => 'Activo',
                'points' => 140,
                'stock' => 6,
                'image_url' => 'imagenes_Misuji/yennefer_figure.jpg'
            ],
            [
                'name' => 'Figura Saber - Fate Series',
                'description' => 'Figura de Saber con su espada Excalibur, traje de caballero y base temática del Santo Grial.',
                'price' => 259.99,
                'size' => '22 cm',
                'state' => 'Activo',
                'points' => 130,
                'stock' => 9,
                'image_url' => 'imagenes_Misuji/saber_figure.jpg'
            ],
            [
                'name' => 'Figura Ryuko Matoi - Kill la Kill',
                'description' => 'Figura de Ryuko con su traje Senketsu, pose dinámica y efectos especiales de tela viva.',
                'price' => 189.99,
                'size' => '21 cm',
                'state' => 'Activo',
                'points' => 95,
                'stock' => 11,
                'image_url' => 'imagenes_Misuji/ryuko_figure.jpg'
            ],
            [
                'name' => 'Figura Megumin - Konosuba',
                'description' => 'Figura de Megumin con su bastón mágico, preparando su explosión. Incluye efectos de magia.',
                'price' => 169.99,
                'size' => '19 cm',
                'state' => 'Activo',
                'points' => 85,
                'stock' => 16,
                'image_url' => 'imagenes_Misuji/megumin_figure.jpg'
            ]
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}
