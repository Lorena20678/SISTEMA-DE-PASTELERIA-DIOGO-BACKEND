<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $productos = [
            // 1. Chocolate
            ['nombre' => 'Chocolate Fudge', 'descripcion' => 'Deliciosa torta de chocolate bañada en fudge artesanal.', 'precio' => 55.00, 'precioActual' => 55.00, 'categoria' => 'Tortas', 'sabor' => 'Chocolate', 'imagen' => 'chocolate_fudge.jpg', 'is_active' => true],
            ['nombre' => 'Cupcake de Chocolate', 'descripcion' => 'Esponjoso cupcake con cobertura de chocolate.', 'precio' => 12.00, 'precioActual' => 12.00, 'categoria' => 'Cupcakes', 'sabor' => 'Chocolate', 'imagen' => 'cupcake_chocolate.jpg', 'is_active' => true],
            ['nombre' => 'Mousse de Chocolate', 'descripcion' => 'Postre frío y cremoso a base de cacao.', 'precio' => 22.00, 'precioActual' => 22.00, 'categoria' => 'Postres', 'sabor' => 'Chocolate', 'imagen' => 'mousse_chocolate.jpg', 'is_active' => true],
            ['nombre' => 'Galletas Chocochip', 'descripcion' => 'Paquete de galletas crujientes con chispas de chocolate.', 'precio' => 18.00, 'precioActual' => 18.00, 'categoria' => 'Galletas', 'sabor' => 'Chocolate', 'imagen' => 'galletas_chocochip.jpg', 'is_active' => true],
            ['nombre' => 'Brownie Meloso', 'descripcion' => 'Clásico brownie fudgy con nueces picadas.', 'precio' => 15.00, 'precioActual' => 15.00, 'categoria' => 'Postres', 'sabor' => 'Chocolate', 'imagen' => 'brownie.jpg', 'is_active' => true],

            // 2. Fresa
            ['nombre' => 'Torta de Fresa', 'descripcion' => 'Bizcocho relleno de crema y fresas frescas.', 'precio' => 50.00, 'precioActual' => 50.00, 'categoria' => 'Tortas', 'sabor' => 'Fresa', 'imagen' => 'torta_fresa.jpg', 'is_active' => true],
            ['nombre' => 'Cupcake de Fresa', 'descripcion' => 'Cupcake decorado con frosting suave de fresa.', 'precio' => 12.00, 'precioActual' => 12.00, 'categoria' => 'Cupcakes', 'sabor' => 'Fresa', 'imagen' => 'cupcake_fresa.jpg', 'is_active' => true],
            ['nombre' => 'Cheesecake de Fresa', 'descripcion' => 'Base crocante con crema de queso y mermelada de fresa.', 'precio' => 38.00, 'precioActual' => 38.00, 'categoria' => 'Postres', 'sabor' => 'Fresa', 'imagen' => 'cheesecake_fresa.jpg', 'is_active' => true],
            ['nombre' => 'Galletas de Fresa', 'descripcion' => 'Galletas rellenas de crema artesanal de fresa.', 'precio' => 16.00, 'precioActual' => 16.00, 'categoria' => 'Galletas', 'sabor' => 'Fresa', 'imagen' => 'galletas_fresa.jpg', 'is_active' => true],
            ['nombre' => 'Tartaleta de Fresa', 'descripcion' => 'Masa sablee rellena de crema pastelera y fresas.', 'precio' => 25.00, 'precioActual' => 25.00, 'categoria' => 'Postres', 'sabor' => 'Fresa', 'imagen' => 'tartaleta_fresa.jpg', 'is_active' => true],

            // 3. Lúcuma
            ['nombre' => 'Torta de Lúcuma', 'descripcion' => 'Exquisita torta con manjar y pulpa de lúcuma.', 'precio' => 60.00, 'precioActual' => 60.00, 'categoria' => 'Tortas', 'sabor' => 'Lúcuma', 'imagen' => 'torta_lucuma.jpg', 'is_active' => true],
            ['nombre' => 'Cupcake de Lúcuma', 'descripcion' => 'Cupcake con crema batida de lúcuma.', 'precio' => 14.00, 'precioActual' => 14.00, 'categoria' => 'Cupcakes', 'sabor' => 'Lúcuma', 'imagen' => 'cupcake_lucuma.jpg', 'is_active' => true],
            ['nombre' => 'Mousse de Lúcuma', 'descripcion' => 'Suave mousse elaborado con lúcuma natural.', 'precio' => 24.00, 'precioActual' => 24.00, 'categoria' => 'Postres', 'sabor' => 'Lúcuma', 'imagen' => 'mousse_lucuma.jpg', 'is_active' => true],
            ['nombre' => 'Galletas de Lúcuma', 'descripcion' => 'Galletas crocantes sabor a lúcuma.', 'precio' => 18.00, 'precioActual' => 18.00, 'categoria' => 'Galletas', 'sabor' => 'Lúcuma', 'imagen' => 'galletas_lucuma.jpg', 'is_active' => true],
            ['nombre' => 'Pionono de Lúcuma', 'descripcion' => 'Bizcochuelo enrollado con manjar blanco y lúcuma.', 'precio' => 28.00, 'precioActual' => 28.00, 'categoria' => 'Postres', 'sabor' => 'Lúcuma', 'imagen' => 'pionono_lucuma.jpg', 'is_active' => true],

            // 4. Caramelo
            ['nombre' => 'Torta de Caramelo', 'descripcion' => 'Torta bañada en caramelo salado y frutos secos.', 'precio' => 58.00, 'precioActual' => 58.00, 'categoria' => 'Tortas', 'sabor' => 'Caramelo', 'imagen' => 'torta_caramelo.jpg', 'is_active' => true],
            ['nombre' => 'Cupcake de Caramelo', 'descripcion' => 'Cupcake relleno de fudge de caramelo.', 'precio' => 13.00, 'precioActual' => 13.00, 'categoria' => 'Cupcakes', 'sabor' => 'Caramelo', 'imagen' => 'cupcake_caramelo.jpg', 'is_active' => true],
            ['nombre' => 'Flan de Caramelo', 'descripcion' => 'Tradicional flan casero con caramelo derretido.', 'precio' => 20.00, 'precioActual' => 20.00, 'categoria' => 'Postres', 'sabor' => 'Caramelo', 'imagen' => 'flan_caramelo.jpg', 'is_active' => true],
            ['nombre' => 'Galletas de Caramelo', 'descripcion' => 'Galletas horneadas con toffee y caramelo.', 'precio' => 17.00, 'precioActual' => 17.00, 'categoria' => 'Galletas', 'sabor' => 'Caramelo', 'imagen' => 'galletas_caramelo.jpg', 'is_active' => true],
            ['nombre' => 'Volcán de Caramelo', 'descripcion' => 'Bizcocho tibio con centro líquido de caramelo.', 'precio' => 26.00, 'precioActual' => 26.00, 'categoria' => 'Postres', 'sabor' => 'Caramelo', 'imagen' => 'volcan_caramelo.jpg', 'is_active' => true],

            // 5. Vainilla
            ['nombre' => 'Torta de Vainilla', 'descripcion' => 'Clásica torta suave perfumada con vainilla natural.', 'precio' => 45.00, 'precioActual' => 45.00, 'categoria' => 'Tortas', 'sabor' => 'Vainilla', 'imagen' => 'torta_vainilla.jpg', 'is_active' => true],
            ['nombre' => 'Cupcake de Vainilla', 'descripcion' => 'Cupcake tradicional con buttercream de vainilla.', 'precio' => 10.00, 'precioActual' => 10.00, 'categoria' => 'Cupcakes', 'sabor' => 'Vainilla', 'imagen' => 'cupcake_vainilla.jpg', 'is_active' => true],
            ['nombre' => 'Crème Brûlée', 'descripcion' => 'Postre francés de crema con capa de azúcar caramelizada.', 'precio' => 30.00, 'precioActual' => 30.00, 'categoria' => 'Postres', 'sabor' => 'Vainilla', 'imagen' => 'creme_brulee.jpg', 'is_active' => true],
            ['nombre' => 'Galletas de Vainilla', 'descripcion' => 'Galletas caseras clásicas sabor a vainilla.', 'precio' => 15.00, 'precioActual' => 15.00, 'categoria' => 'Galletas', 'sabor' => 'Vainilla', 'imagen' => 'galletas_vainilla.jpg', 'is_active' => true],
            ['nombre' => 'Pudín de Vainilla', 'descripcion' => 'Cremoso pudín casero con toque de canela.', 'precio' => 18.00, 'precioActual' => 18.00, 'categoria' => 'Postres', 'sabor' => 'Vainilla', 'imagen' => 'puddin_vainilla.jpg', 'is_active' => true],
        ];

        foreach ($productos as $prod) {
            Product::create($prod);
        }
    }
}