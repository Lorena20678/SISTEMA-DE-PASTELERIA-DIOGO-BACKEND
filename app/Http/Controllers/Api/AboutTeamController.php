<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class AboutTeamController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'fundadores' => [
                    [
                        'nombre' => 'Diogo Silva',
                        'cargo' => 'Fundador y Maestro Pastelero Principal',
                        'foto' => '/torta_spayderman.jpg',
                    ],
                    [
                        'nombre' => 'Camila Torres',
                        'cargo' => 'Cofundadora y Directora de Innovación y Recetas',
                        'foto' => '/torta_unicornio.jpg',
                    ],
                ],
                'sedes' => [
                    [
                        'nombre' => 'Sede Chilca',
                        'personal' => [
                            ['nombre' => 'Pedro Rojas', 'cargo' => 'Encargado de Local', 'foto' => '/torta_futbol.jpg'],
                            ['nombre' => 'Lucía Gomez', 'cargo' => 'Atención al Cliente', 'foto' => '/torta_unicornio.jpg'],
                            ['nombre' => 'Marco Díaz', 'cargo' => 'Horno y Producción', 'foto' => '/torta_spayderman.jpg'],
                            ['nombre' => 'Ana Pérez', 'cargo' => 'Repostería y Decoración', 'foto' => '/torta_futbol.jpg'],
                        ],
                    ],
                    [
                        'nombre' => 'Sede Huancayo',
                        'personal' => [
                            ['nombre' => 'Jorge Luis', 'cargo' => 'Jefe de Sede', 'foto' => '/torta_unicornio.jpg'],
                            ['nombre' => 'Rosa Huamán', 'cargo' => 'Caja y Ventas', 'foto' => '/torta_spayderman.jpg'],
                            ['nombre' => 'David Castro', 'cargo' => 'Maestro Pastelero', 'foto' => '/torta_futbol.jpg'],
                            ['nombre' => 'Carmen Vega', 'cargo' => 'Atención al Cliente', 'foto' => '/torta_unicornio.jpg'],
                        ],
                    ],
                    [
                        'nombre' => 'Sede El Tambo',
                        'personal' => [
                            ['nombre' => 'Raúl Espinoza', 'cargo' => 'Administrador', 'foto' => '/torta_spayderman.jpg'],
                            ['nombre' => 'Elena Ramos', 'cargo' => 'Repostería', 'foto' => '/torta_futbol.jpg'],
                            ['nombre' => 'Bruno Díaz', 'cargo' => 'Asistente de Horno', 'foto' => '/torta_unicornio.jpg'],
                            ['nombre' => 'Sandra Cárdenas', 'cargo' => 'Ventas', 'foto' => '/torta_spayderman.jpg'],
                        ],
                    ],
                    [
                        'nombre' => 'Sede Ucayali',
                        'personal' => [
                            ['nombre' => 'Fernando Ríos', 'cargo' => 'Jefe de Sede', 'foto' => '/torta_futbol.jpg'],
                            ['nombre' => 'Patricia Paredes', 'cargo' => 'Atención al Cliente', 'foto' => '/torta_unicornio.jpg'],
                            ['nombre' => 'Victor Medina', 'cargo' => 'Maestro Pastelero', 'foto' => '/torta_spayderman.jpg'],
                            ['nombre' => 'Liliana Rios', 'cargo' => 'Decoración', 'foto' => '/torta_futbol.jpg'],
                        ],
                    ],
                    [
                        'nombre' => 'Sede Piura',
                        'personal' => [
                            ['nombre' => 'Arturo Seminario', 'cargo' => 'Administrador', 'foto' => '/torta_unicornio.jpg'],
                            ['nombre' => 'Diana Morán', 'cargo' => 'Caja y Ventas', 'foto' => '/torta_futbol.jpg'],
                            ['nombre' => 'Gino Benites', 'cargo' => 'Horno', 'foto' => '/torta_spayderman.jpg'],
                            ['nombre' => 'Milagros Zapata', 'cargo' => 'Pastelería', 'foto' => '/torta_unicornio.jpg'],
                        ],
                    ],
                    [
                        'nombre' => 'Sede Ica',
                        'personal' => [
                            ['nombre' => 'Héctor Falcón', 'cargo' => 'Jefe de Sede', 'foto' => '/torta_spayderman.jpg'],
                            ['nombre' => 'Sofía Lévano', 'cargo' => 'Atención al Cliente', 'foto' => '/torta_unicornio.jpg'],
                            ['nombre' => 'Renzo Picón', 'cargo' => 'Maestro Pastelero', 'foto' => '/torta_futbol.jpg'],
                            ['nombre' => 'Valeria Torres', 'cargo' => 'Decoración', 'foto' => '/torta_spayderman.jpg'],
                        ],
                    ],
                ],
            ],
        ]);
    }
}