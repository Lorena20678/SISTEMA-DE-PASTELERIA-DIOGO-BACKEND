<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar temporalmente la verificación de claves foráneas para poder vaciar la tabla
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $productos = [
            // ── CATEGORÍA: TORTAS (6) ──
            [
                'nombre' => 'Torta Red Velvet',
                'descripcion' => 'Bizcocho terciopelo rojo con capas de crema de queso y toque de vainilla.',
                'precio' => 60.00,
                'precioActual' => 55.00,
                'imagen' => 'https://images.unsplash.com/photo-1586985289688-ca3cf47d3e6e?w=500',
                'categoria' => 'Tortas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Torta Tres Leches',
                'descripcion' => 'Bizcocho esponjoso bañado en mezcla artesanal de tres leches y merengue.',
                'precio' => 50.00,
                'precioActual' => 45.00,
                'imagen' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=500',
                'categoria' => 'Tortas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Torta Selva Negra',
                'descripcion' => 'Chocolate húmedo con cerezas maceradas, licor suave y crema batida.',
                'precio' => 70.00,
                'precioActual' => 65.00,
                'imagen' => 'https://images.unsplash.com/photo-1535141192574-5d4897c13136?w=500',
                'categoria' => 'Tortas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Torta de Zanahoria & Nuez',
                'descripcion' => 'Especiada con canela, nueces picadas y suave glaseado de queso crema.',
                'precio' => 58.00,
                'precioActual' => 52.00,
                'imagen' => 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?w=500',
                'categoria' => 'Tortas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Torta Chocolate Fudge',
                'descripcion' => 'Capa sobre capa de puro chocolate bitter y fudge artesanal de la casa.',
                'precio' => 65.00,
                'precioActual' => 60.00,
                'imagen' => 'https://images.unsplash.com/photo-1606890737304-57a1ca8a5b62?w=500',
                'categoria' => 'Tortas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Torta de Maracuyá',
                'descripcion' => 'Bizcochuelo de vainilla humedecido con almíbar cítrico y mousse de maracuyá.',
                'precio' => 55.00,
                'precioActual' => 48.00,
                'imagen' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=500',
                'categoria' => 'Tortas',
                'is_active' => true,
            ],

            // ── CATEGORÍA: CUPCAKES (5) ──
            [
                'nombre' => 'Pack Cupcakes Choco-Fudge (2 un.)',
                'descripcion' => 'Dúo de cupcakes de chocolate intenso decorados con frosting de cacao.',
                'precio' => 28.00,
                'precioActual' => 25.00,
                'imagen' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=500',
                'categoria' => 'Cupcakes',
                'is_active' => true,
            ],
            [
                'nombre' => 'Cupcake Vainilla & Fresa',
                'descripcion' => 'Base suave de vainilla relleno de mermelada de fresas naturales.',
                'precio' => 12.00,
                'precioActual' => 10.00,
                'imagen' => 'https://images.unsplash.com/photo-1576618148400-f54bed99fcfd?w=500',
                'categoria' => 'Cupcakes',
                'is_active' => true,
            ],
            [
                'nombre' => 'Cupcake Red Velvet',
                'descripcion' => 'Miniversión de nuestra famosa torta Red Velvet con rosetón de crema de queso.',
                'precio' => 12.00,
                'precioActual' => 11.00,
                'imagen' => 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?w=500',
                'categoria' => 'Cupcakes',
                'is_active' => true,
            ],
            [
                'nombre' => 'Cupcake Menta & Chocolate',
                'descripcion' => 'Bizcocho de chocolate bitter coronado con crema refrescante de menta.',
                'precio' => 13.00,
                'precioActual' => 11.50,
                'imagen' => 'https://images.unsplash.com/photo-1587668178277-295251f900ce?w=500',
                'categoria' => 'Cupcakes',
                'is_active' => true,
            ],
            [
                'nombre' => 'Box Temático Cupcakes (6 un.)',
                'descripcion' => 'Caja surtida con toppings variados: chispas, choco-fudge y crema chantilly.',
                'precio' => 60.00,
                'precioActual' => 50.00,
                'imagen' => 'https://images.unsplash.com/photo-1599785209707-a456fc1337cc?w=500',
                'categoria' => 'Cupcakes',
                'is_active' => true,
            ],

            // ── CATEGORÍA: POSTRES (5) ──
            [
                'nombre' => 'Pie de Limón Artesanal',
                'descripcion' => 'Masa sablé crocante con crema ácida de limón y merengue italiano tostado.',
                'precio' => 40.00,
                'precioActual' => 35.00,
                'imagen' => 'https://images.unsplash.com/photo-1519869325930-281384150729?w=500',
                'categoria' => 'Postres',
                'is_active' => true,
            ],
            [
                'nombre' => 'Cheesecake de Frutos Rojos',
                'descripcion' => 'Cremoso pastel horneado estilo Nueva York cubierto de coulís de frutos rojos.',
                'precio' => 65.00,
                'precioActual' => 60.00,
                'imagen' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=500',
                'categoria' => 'Postres',
                'is_active' => true,
            ],
            [
                'nombre' => 'Tiramisú Clásico Italiano',
                'descripcion' => 'Bizcochotelas embebidas en café espresso, licor y queso mascarpone.',
                'precio' => 42.00,
                'precioActual' => 38.00,
                'imagen' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=500',
                'categoria' => 'Postres',
                'is_active' => true,
            ],
            [
                'nombre' => 'Crema Volteada',
                'descripcion' => 'Textura suave y sedosa al baño maría bañada en caramelo líquido rubio.',
                'precio' => 35.00,
                'precioActual' => 30.00,
                'imagen' => 'https://images.unsplash.com/photo-1528975604071-b4dc52a2d18c?w=500',
                'categoria' => 'Postres',
                'is_active' => true,
            ],
            [
                'nombre' => 'Mousse de Lucuma en Vaso',
                'descripcion' => 'Suave mousse de pulpa concentrada de lúcuma con base de galleta y chocolate.',
                'precio' => 15.00,
                'precioActual' => 12.00,
                'imagen' => 'https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?w=500',
                'categoria' => 'Postres',
                'is_active' => true,
            ],

            // ── CATEGORÍA: GALLETAS (5) ──
            [
                'nombre' => 'Caja de Galletas Surtidas (12 un.)',
                'descripcion' => 'Variedad de chispas de chocolate, avena con pasas y mantequilla.',
                'precio' => 30.00,
                'precioActual' => 25.00,
                'imagen' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=500',
                'categoria' => 'Galletas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Choco-Chip Chuncas (4 un.)',
                'descripcion' => 'Galletas grandes crocantes por fuera y suaves en el centro con trozos de chocolate.',
                'precio' => 18.00,
                'precioActual' => 15.00,
                'imagen' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=500',
                'categoria' => 'Galletas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Alfajores Maicena (8 un.)',
                'descripcion' => 'Masa que se deshace en la boca, rellenos de manjarblanco casero y coco.',
                'precio' => 20.00,
                'precioActual' => 16.00,
                'imagen' => 'https://images.unsplash.com/photo-1590080875515-8a3a8dc5735e?w=500',
                'categoria' => 'Galletas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Macarons Franceses (6 un.)',
                'descripcion' => 'Crujientes galletas de harina de almendras rellenas de ganache de sabores.',
                'precio' => 35.00,
                'precioActual' => 30.00,
                'imagen' => 'https://images.unsplash.com/photo-1569864358642-9d1684040f43?w=500',
                'categoria' => 'Galletas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Galletas de Avena & Miel',
                'descripcion' => 'Opción nutritiva endulzada con miel de abeja y chías espolvoreadas.',
                'precio' => 16.00,
                'precioActual' => 14.00,
                'imagen' => 'https://images.unsplash.com/photo-1584278860011-678e30931215?w=500',
                'categoria' => 'Galletas',
                'is_active' => true,
            ],

            // ── CATEGORÍA: BEBIDAS & BOCADITOS (4) ──
            [
                'nombre' => 'Empanada de Carne Receta Diogo',
                'descripcion' => 'Masa hojaldrada rellena de carne picada sazonada, huevo y aceitunas.',
                'precio' => 9.00,
                'precioActual' => 8.00,
                'imagen' => 'https://images.unsplash.com/photo-1628102491629-778571d893a3?w=500',
                'categoria' => 'Bocaditos',
                'is_active' => true,
            ],
            [
                'nombre' => 'Milkshake de Fresa & Crema',
                'descripcion' => 'Batido helado con fresas del valle y abundante crema chantilly.',
                'precio' => 14.00,
                'precioActual' => 12.00,
                'imagen' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=500',
                'categoria' => 'Bebidas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Café Cappuccino Italiano',
                'descripcion' => 'Expresso doble concentrado con leche vaporizada y espumada.',
                'precio' => 10.00,
                'precioActual' => 8.50,
                'imagen' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?w=500',
                'categoria' => 'Bebidas',
                'is_active' => true,
            ],
            [
                'nombre' => 'Triple de Pollo & Durazno',
                'descripcion' => 'Sándwich triple en pan molde integral con pechuga deshilachada y duraznos.',
                'precio' => 11.00,
                'precioActual' => 9.50,
                'imagen' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=500',
                'categoria' => 'Bocaditos',
                'is_active' => true,
            ]
        ];

        foreach ($productos as $prod) {
            Product::create($prod);
        }
    }
}