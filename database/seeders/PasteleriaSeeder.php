<?php

namespace Database\Seeders;

use App\Models\CustomizationOption;
use App\Models\Product;
use Illuminate\Database\Seeder;

class PasteleriaSeeder extends Seeder
{
    public function run(): void
    {
        Product::firstOrCreate(
            ['nombre' => 'Torta Selva Negra'],
            [
                'descripcion' => 'Bizcocho de chocolate con crema chantilly y cerezas al marrasquino.',
                'precio' => 65.00,
                'precioActual' => 65.00,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['nombre' => 'Torta Tres Leches'],
            [
                'descripcion' => 'Bañada en mezcla de tres leches con cobertura de merengue italiano.',
                'precio' => 55.00,
                'precioActual' => 55.00,
                'is_active' => true,
            ]
        );

        $options = [
            ['category' => 'Relleno', 'name' => 'Manjarblanco con Nuez', 'extra_price' => 5.00],
            ['category' => 'Relleno', 'name' => 'Fudge Artesanal', 'extra_price' => 6.00],
            ['category' => 'Tamaño', 'name' => '10 Porciones', 'extra_price' => 0.00],
            ['category' => 'Tamaño', 'name' => '20 Porciones', 'extra_price' => 25.00],
        ];

        foreach ($options as $option) {
            CustomizationOption::firstOrCreate(
                [
                    'category' => $option['category'],
                    'name' => $option['name'],
                ],
                [
                    'extra_price' => $option['extra_price'],
                ]
            );
        }
    }
}