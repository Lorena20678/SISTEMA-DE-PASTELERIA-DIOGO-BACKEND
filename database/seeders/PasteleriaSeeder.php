<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\CustomizationOption;

class PasteleriaSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Torta Selva Negra',
            'description' => 'Bizcocho de chocolate con crema chantilly y cerezas al marrasquino.',
            'price' => 65.00,
            'is_active' => true
        ]);

        Product::create([
            'name' => 'Torta Tres Leches',
            'description' => 'Bañada en mezcla de tres leches con cobertura de merengue italiano.',
            'price' => 55.00,
            'is_active' => true
        ]);

        CustomizationOption::create(['category' => 'Relleno', 'name' => 'Manjarblanco con Nuez', 'extra_price' => 5.00]);
        CustomizationOption::create(['category' => 'Relleno', 'name' => 'Fudge Artesanal', 'extra_price' => 6.00]);
        CustomizationOption::create(['category' => 'Tamaño', 'name' => '10 Porciones', 'extra_price' => 0.00]);
        CustomizationOption::create(['category' => 'Tamaño', 'name' => '20 Porciones', 'extra_price' => 25.00]);
    }
}