<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CakeDesign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CakeDesignController extends Controller
{
    private const TAMANO_PRECIOS = [
        'Mini'     => 45.00,
        'Pequeña'  => 45.00,
        'Mediana'  => 85.00,
        'Grande'   => 120.00,
        'Familiar' => 120.00,
    ];

    private const RECARGO_POR_PISO_EXTRA = 45.00;

    public function quote(Request $request)
    {
        $validated = $request->validate([
            'pisos'        => 'nullable|max:40',
            'tamano'       => 'nullable|string|max:60',
            'tematica'     => 'nullable|string|max:80',
            'guide_prompt' => 'nullable|string|max:2000',
        ]);

        $pisosInput  = trim((string) ($validated['pisos'] ?? '1 piso'));
        $tamanoInput = trim((string) ($validated['tamano'] ?? 'Mediana'));
        $tematica    = strtolower(trim((string) ($validated['tematica'] ?? 'cumpleanos')));
        $prompt      = strtolower(trim((string) ($validated['guide_prompt'] ?? '')));

        $pisosNum   = max(1, (int) preg_replace('/\D+/', '', $pisosInput) ?: 1);
        $basePrecio = self::TAMANO_PRECIOS[$tamanoInput] ?? 85.00;
        $precio     = round($basePrecio + max(0, $pisosNum - 1) * self::RECARGO_POR_PISO_EXTRA, 2);

        $texto = "{$prompt} {$tematica}";

        $sugerencias = match (true) {
            str_contains($texto, 'haaland') || str_contains($texto, 'haland') || str_contains($texto, 'futbol') || str_contains($texto, 'fútbol') || str_contains($texto, 'soccer') || str_contains($texto, 'player') || str_contains($texto, 'jersey')
                => [
                    'Topper de jugador al medio',
                    'Campo de fútbol en la parte superior',
                    'Camiseta y número en el topper',
                    'Balón de fútbol encima',
                    'Esferas decorativas en los colores del equipo',
                    'Bordes prolijos en los lados altos',
                    'Detalles con brillo o grageas',
                ],
            str_contains($texto, 'minion') || str_contains($texto, 'minio')
                => [
                    'Figuras de Minions encima',
                    'Overoles azules y amarillo',
                    'Baño drip con detalles dulces',
                    'Macarons y dulces temáticos',
                    'Estrellas y confeti de azúcar',
                    'Letras o número decorativo al frente',
                    'Acabado alegre y colorido',
                ],
            str_contains($texto, 'paw patrol') || str_contains($texto, 'patrulla') || str_contains($texto, 'puppy') || str_contains($texto, 'dog')
                => [
                    'Cachorros de rescate encima',
                    'Carritos y detalles temáticos',
                    'Huellas y huesos decorativos',
                    'Rojo, azul y amarillo',
                    'Esferas y grageas de colores',
                    'Estrellas y toppers festivos',
                ],
            str_contains($texto, 'spider') || str_contains($texto, 'hero') || str_contains($texto, 'super') || str_contains($texto, 'marvel') || str_contains($texto, 'dc')
                => [
                    'Topper de superhéroe al centro',
                    'Colores intensos del personaje',
                    'Estrellas y emblemas decorativos',
                    'Esferas y detalles en relieve',
                    'Bordes definidos y acabado limpio',
                ],
            str_contains($texto, 'princess') || str_contains($texto, 'princesa') || str_contains($texto, 'unicorn') || str_contains($texto, 'fairy')
                => [
                    'Topper de princesa o unicornio',
                    'Tonos pastel, lilas o dorados',
                    'Perlas y detalles delicados',
                    'Estrellas y acentos de fantasía',
                    'Bordes suaves y acabado elegante',
                ],
            str_contains($texto, 'kpop') || str_contains($texto, 'idol') || str_contains($texto, 'anime') || str_contains($texto, 'singer') || str_contains($texto, 'girl')
                => [
                    'Toppers de personajes al centro',
                    'Paleta de colores de la imagen',
                    'Estrellas, brillos y dulces',
                    'Esferas decorativas alrededor',
                    'Acabado moderno y llamativo',
                ],
            str_contains($texto, 'dino') || str_contains($texto, 'dinosaur')
                => [
                    'Figuras de dinosaurios encima',
                    'Hojas verdes y detalles tropicales',
                    'Tonos verdes y tierra',
                    'Estrellas y grageas decorativas',
                    'Bordes limpios y acabado divertido',
                ],
            str_contains($texto, 'game') || str_contains($texto, 'gamer') || str_contains($texto, 'controller')
                => [
                    'Topper temático de videojuegos',
                    'Colores neón o contrastantes',
                    'Estrellas y detalles decorativos',
                    'Esferas y grageas en la superficie',
                ],
            $tematica === 'boda' || str_contains($texto, 'wedding') || str_contains($texto, 'bride') || str_contains($texto, 'groom')
                => [
                    'Pareja o novios al centro',
                    'Flores blancas y detalles dorados',
                    'Perlas y bordes delicados',
                    'Acabado elegante y romántico',
                ],
            $tematica === 'promocion' || str_contains($texto, 'graduation')
                => [
                    'Birrete y detalles de logro',
                    'Dorado, negro o colores de promoción',
                    'Estrellas y cintas decorativas',
                    'Acabado festivo y elegante',
                ],
            $tematica === 'bautizo' || str_contains($texto, 'baptism')
                => [
                    'Topper tierno de bautizo',
                    'Celeste, blanco o rosado suave',
                    'Perlas y bordes delicados',
                    'Estrellas y acabado dulce',
                ],
            $tematica === 'aniversario'
                => [
                    'Corazones o detalles románticos',
                    'Flores o acentos dorados',
                    'Bordes prolijos y acabado fino',
                    'Estilo elegante de celebración',
                ],
            $tematica === 'baby_shower' || $tematica === 'baby-shower' || str_contains($texto, 'baby')
                => [
                    'Osito o detalles de bebé',
                    'Celeste o rosado pastel',
                    'Estrellas, nubes y dulces',
                    'Acabado tierno y delicado',
                ],
            default
                => [
                    'Topper principal inspirado en la imagen',
                    'Colores predominantes de la referencia',
                    'Esferas y grageas decorativas',
                    'Bordes altos y prolijos',
                    'Estrellas y detalles temáticos',
                    'Acabado limpio de pastelería',
                ],
        };

        return response()->json([
            'success'     => true,
            'precio'      => $precio,
            'sugerencias' => $sugerencias,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'usuario_nombre'       => 'nullable|string|max:120',
            'titulo'               => 'required|string|max:180',
            'tematica'             => 'nullable|string|max:80',
            'forma'                => 'nullable|string|max:60',
            'pisos'                => 'nullable|integer|min:1|max:6',
            'tamano'               => 'nullable|string|max:60',
            'sabor'                => 'required|string|max:100',
            'relleno'              => 'required|string|max:100',
            'especificaciones'     => 'nullable|string|max:1000',
            'guide_prompt'         => 'nullable|string|max:2000',
            'dedicatoria'          => 'nullable|string|max:300',
            'precio'               => 'nullable|numeric|min:0',
            'image_url'            => 'required|string|max:500',
            'compartida_comunidad' => 'nullable|boolean',
        ]);

        $usuarioNombre = trim((string) ($validated['usuario_nombre'] ?? ''));
        if ($usuarioNombre === '') {
            $usuarioNombre = optional($request->user())->name ?: 'Cliente Diogo';
        }

        $cake = CakeDesign::create([
            'user_id'               => optional($request->user())->id,
            'usuario_nombre'        => mb_substr($usuarioNombre, 0, 120),
            'titulo'                => mb_substr((string) $validated['titulo'], 0, 180),
            'tematica'              => mb_substr((string) ($validated['tematica'] ?? 'Cumpleaños'), 0, 80),
            'forma'                 => mb_substr((string) ($validated['forma'] ?? 'Redonda'), 0, 60),
            'pisos'                 => $validated['pisos'] ?? 1,
            'tamano'                => mb_substr((string) ($validated['tamano'] ?? 'Mediana'), 0, 60),
            'sabor'                 => mb_substr((string) $validated['sabor'], 0, 100),
            'relleno'               => mb_substr((string) $validated['relleno'], 0, 100),
            'especificaciones'      => isset($validated['especificaciones']) ? mb_substr((string) $validated['especificaciones'], 0, 1000) : null,
            'guide_prompt'          => isset($validated['guide_prompt']) ? mb_substr((string) $validated['guide_prompt'], 0, 2000) : null,
            'dedicatoria'           => isset($validated['dedicatoria']) ? mb_substr((string) $validated['dedicatoria'], 0, 300) : null,
            'precio'                => $validated['precio'] ?? 85.00,
            'reutilizaciones_count' => 0,
            'premio_otorgado'       => false,
            'image_url'             => mb_substr((string) $validated['image_url'], 0, 500),
            'compartida_comunidad'  => $validated['compartida_comunidad'] ?? true,
        ]);

        $formateador = app(HistorialTortaController::class);

        return response()->json([
            'success' => true,
            'message' => 'Torta guardada en el historial',
            'data'    => $formateador->formatearTorta($cake),
        ], 201);
    }

    public function extractGuidePrompt(Request $request)
    {
        $request->validate([
            'foto_guia_tematica' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
            'image_url'          => 'nullable|url|max:1000',
            'contexto'           => 'nullable|string|max:120',
        ]);

        $accountId = config('services.cloudflare.account_id') ?? env('CLOUDFLARE_ACCOUNT_ID');
        $apiToken  = config('services.cloudflare.api_token') ?? env('CLOUDFLARE_API_TOKEN');

        if (empty($accountId) || empty($apiToken)) {
            return response()->json([
                'success' => false,
                'message' => 'Falta configurar CLOUDFLARE_ACCOUNT_ID o CLOUDFLARE_API_TOKEN en el backend.',
            ], 500);
        }

        $imageBytes = null;
        $sourceName = 'imagen_guia.jpg';
        $contexto   = trim((string) ($request->input('contexto') ?? ''));

        if ($request->hasFile('foto_guia_tematica')) {
            $file       = $request->file('foto_guia_tematica');
            $sourceName = $file->getClientOriginalName();
            $imageBytes = @file_get_contents($file->getRealPath());
        } elseif (!empty($request->input('image_url'))) {
            $url        = $request->input('image_url');
            $sourceName = basename(parse_url($url, PHP_URL_PATH) ?: 'referencia_web.jpg');
            try {
                $imgRes = Http::timeout(20)
                    ->withHeaders(['User-Agent' => 'DiogoCakeDesigner/1.0'])
                    ->when(app()->environment('local'), fn ($req) => $req->withoutVerifying())
                    ->get($url);
                if ($imgRes->successful()) {
                    $imageBytes = $imgRes->body();
                }
            } catch (\Throwable $e) {
                $imageBytes = null;
            }
        }

        if (!$imageBytes) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo leer la imagen para extraer el prompt.',
            ], 422);
        }

        $guidePrompt = $this->describeBytesForCake($imageBytes, $accountId, $apiToken, $contexto);

        if ($guidePrompt === '') {
            return response()->json([
                'success' => false,
                'message' => 'Mistral Vision en Cloudflare no devolvió descripción de la imagen. Revisa storage/logs/laravel.log.',
            ], 502);
        }

        return response()->json([
            'success'      => true,
            'guide_prompt' => $guidePrompt,
            'file_name'    => $sourceName,
        ]);
    }

    private function limpiarTextoMotivo(string $texto, int $maxChars = 180): string
    {
        $limpio = preg_replace('/\*+/', '', $texto);
        $limpio = preg_replace('/\b\d+\)\s*|\b\d+\.\s*/u', ' ', (string) $limpio);
        $limpio = preg_replace('/\s+/', ' ', trim((string) $limpio));
        $limpio = preg_replace('/[^\p{L}\p{N}\s,.-:]/u', '', (string) $limpio);
        $limpio = trim((string) $limpio);

        if (mb_strlen($limpio) > $maxChars) {
            $cortado = mb_substr($limpio, 0, $maxChars);
            $ultimoEspacio = mb_strrpos($cortado, ' ');
            $limpio = $ultimoEspacio !== false ? mb_substr($cortado, 0, $ultimoEspacio) : $cortado;
        }

        return trim($limpio);
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'tematica'           => 'required|string',
            'forma'              => 'nullable|string',
            'tamano'             => 'required|string',
            'sabor'              => 'required|string',
            'relleno'            => 'required|string',
            'pisos'              => 'nullable|max:40',
            'nivel'              => 'nullable|string|max:60',
            'edad_fecha'         => 'nullable|string|max:40',
            'dedicatoria'        => 'nullable|string|max:80',
            'especificaciones'   => 'nullable|string|max:400',
            'detalles'           => 'nullable|string|max:400',
            'descripcion'        => 'nullable|string|max:400',
            'guide_prompt'       => 'nullable|string|max:2000',
            'fecha_entrega'      => 'nullable|string|max:40',
            'usuario_nombre'     => 'nullable|string|max:120',
            'foto_referencia'    => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
            'foto_guia_tematica' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
        ]);

        $formaSeleccionada = trim((string) ($data['forma'] ?? 'Redonda'));
        if ($formaSeleccionada === '') {
            $formaSeleccionada = 'Redonda';
        }

        $shapePromptMap = [
            'Redonda'     => 'tall thick round cake on round board',
            'Cuadrada'    => 'tall thick square cake with sharp corners on square board',
            'Corazón'     => 'tall thick heart-shaped cake on cake board',
            'Rectangular' => 'tall thick rectangular cake with straight sides on rectangular board',
        ];

        $sizeMap = [
            'Mini'     => 'small tall cake',
            'Pequeña'  => 'small tall cake',
            'Mediana'  => 'medium tall cake',
            'Grande'   => 'large tall cake',
            'Familiar' => 'large tall cake',
        ];

        $flavorMap = [
            'Chocolate'                    => 'chocolate frosting with neat borders',
            'Vainilla'                     => 'vanilla frosting with neat borders',
            'Red Velvet'                   => 'red velvet frosting with neat borders',
            'Lúcuma'                       => 'lucuma frosting with neat borders',
            'Maracuyá'                     => 'passion fruit frosting with neat borders',
            'Tres Leches'                  => 'creamy whipped frosting with neat borders',
            'Zanahoria y Nueces'           => 'spiced carrot frosting with neat borders',
            'Moka y Café'                  => 'mocha coffee frosting with neat borders',
            'Naranja con Chispas'          => 'orange frosting with neat borders',
            'Buttercream'                  => 'smooth buttercream frosting with neat borders',
            'Fondant'                      => 'smooth fondant cake with crisp edges',
            'Chantilly Cremoso'            => 'creamy chantilly frosting with neat borders',
            'Merengue Italiano'            => 'smooth Italian meringue frosting with neat borders',
            'Ganache de Chocolate Blanco'  => 'white chocolate ganache frosting with neat borders',
            'Drip con Macarons y Dulces'   => 'smooth frosting with drip glaze and sweets on top',
        ];

        $fillingMap = [
            'Fresa'                       => 'strawberry filling',
            'Manjar'                      => 'dulce de leche filling',
            'Ganache'                     => 'chocolate ganache',
            'Oreo'                        => 'oreo cream',
            'Fudge'                       => 'chocolate fudge',
            'Crema Pastelera'             => 'pastry cream',
            'Nutella y Avellanas'         => 'hazelnut chocolate',
            'Frutos Rojos'                => 'berry filling',
            'Queso Crema'                 => 'cream cheese frosting',
            'Manjarblanco con Nuez'       => 'dulce de leche and walnut filling',
            'Fudge Artesanal'             => 'artisan chocolate fudge filling',
            'Lúcuma con Manjar'           => 'lucuma and dulce de leche filling',
            'Fresa con Crema'             => 'fresh strawberry and cream filling',
            'Choco-Avellana'              => 'chocolate hazelnut filling',
            'Crema Pastelera con Durazno' => 'pastry cream and peach filling',
            'Oreo y Crema Vainilla'       => 'oreo and vanilla cream filling',
        ];

        $shapeEnglish = $shapePromptMap[$formaSeleccionada] ?? "tall thick {$formaSeleccionada} cake";
        $sizeDesc     = $sizeMap[$data['tamano']] ?? "tall cake size {$data['tamano']}";
        $flavorDesc   = $flavorMap[$data['sabor']] ?? "{$data['sabor']} frosting";
        $fillingDesc  = $fillingMap[$data['relleno']] ?? "{$data['relleno']} filling";

        $hasPhoto      = $request->hasFile('foto_referencia');
        $hasThemeGuide = $request->hasFile('foto_guia_tematica');

        $pisosInput = trim((string) ($data['pisos'] ?? $request->input('pisos', '')));
        $pisosNum = 1;
        if (preg_match('/([1-6])/', $pisosInput, $pMatch)) {
            $pisosNum = max(1, min(6, (int) $pMatch[1]));
        } elseif (str_contains(mb_strtolower($data['tematica']), 'boda') || str_contains(mb_strtolower($data['tematica']), 'bodas')) {
            $pisosNum = 3;
        }

        $tiersPrompt = $pisosNum === 1
            ? "Single-tier {$shapeEnglish}"
            : "{$pisosNum}-tier {$shapeEnglish}";

        $accountId = config('services.cloudflare.account_id') ?? env('CLOUDFLARE_ACCOUNT_ID');
        $apiToken  = config('services.cloudflare.api_token') ?? env('CLOUDFLARE_API_TOKEN');
        $model     = '@cf/black-forest-labs/flux-1-schnell';

        if (empty($accountId) || empty($apiToken)) {
            return response()->json([
                'success' => false,
                'message' => 'Falta configurar CLOUDFLARE_ACCOUNT_ID o CLOUDFLARE_API_TOKEN en el backend.',
            ], 500);
        }

        $rawSpecs = trim((string) (
            $data['especificaciones']
            ?? $data['detalles']
            ?? $data['descripcion']
            ?? $request->input('especificaciones', '')
        ));
        $hasCustomSpecs = ($rawSpecs !== '');

        $guideVisionDesc = trim((string) ($data['guide_prompt'] ?? ''));
        if ($guideVisionDesc === '' && $hasThemeGuide) {
            $guideVisionDesc = $this->describeGuideImageForCake(
                $request->file('foto_guia_tematica')->getRealPath(),
                $accountId,
                $apiToken,
                $data['tematica']
            );
        }
        $guideVisionDesc = $this->limpiarTextoMotivo((string) $guideVisionDesc, 450);
        $hasGuidePrompt  = ($guideVisionDesc !== '' || $hasThemeGuide);

        // 1. Motivo principal de la imagen importada (máxima prioridad)
        $motivoCompacto = $this->limpiarTextoMotivo($guideVisionDesc, 160);
        if ($motivoCompacto !== '') {
            $mainSubjectPrompt = "Main subject on cake top: {$motivoCompacto}. ";
        } elseif ($hasThemeGuide) {
            $mainSubjectPrompt = "Main subject from reference photo on cake top. ";
        } else {
            $temaLimpio = $this->limpiarTextoMotivo((string) $data['tematica'], 60);
            $mainSubjectPrompt = "Main cake theme: {$temaLimpio}. ";
        }

        // 2. Estructura base de la torta (forma, pisos, tamaño, decoración y relleno)
        $structurePrompt = "{$tiersPrompt}, {$sizeDesc}, {$flavorDesc}, {$fillingDesc}. ";

        // 3. Detalles extra añadidos por el cliente (especificaciones)
        $extraKeywordMap = [
            'topper de jugador' => 'player topper on top, ',
            'camiseta y numero' => 'jersey number topper on top, ',
            'camiseta y número' => 'jersey number topper on top, ',
            'campo de futbol'   => 'green soccer field top with white lines, ',
            'campo de fútbol'   => 'green soccer field top with white lines, ',
            'cancha'            => 'green soccer field top with white lines, ',
            'futbol'            => 'soccer accents on top, ',
            'fútbol'            => 'soccer accents on top, ',
            'balon'             => 'mini soccer ball on top, ',
            'balón'             => 'mini soccer ball on top, ',
            'balones'           => 'mini soccer balls on top, ',
            'trofeo'            => 'small trophy on top, ',
            'esferas'           => 'decorative spheres around cake, ',
            'bordes prolijos'   => 'neat piped borders, ',
            'bano drip'         => 'drip glaze accent, ',
            'baño drip'         => 'drip glaze accent, ',
            'macarons'          => 'macarons on top, ',
            'brillos'           => 'subtle shimmer, ',
            'brillo'            => 'subtle shimmer, ',
            'grageas'           => 'sprinkles accents, ',
            'flores'            => 'floral accents, ',
            'perlas'            => 'pearl accents, ',
            'birrete'           => 'graduation cap accent, ',
        ];

        $extrasPrompt = '';
        if ($hasCustomSpecs) {
            $specsLower = mb_strtolower($rawSpecs);
            $extraHints = '';
            foreach ($extraKeywordMap as $needle => $visualHint) {
                if (str_contains($specsLower, $needle) && !str_contains($extraHints, $visualHint)) {
                    $extraHints .= $visualHint;
                }
            }
            $cleanSpecs = $this->limpiarTextoMotivo($rawSpecs, 100);
            if ($extraHints !== '') {
                $extrasPrompt = "Extra accents: {$extraHints}";
            } elseif ($cleanSpecs !== '') {
                $extrasPrompt = "Extra accents: {$cleanSpecs}. ";
            }
        }

        $edadFechaInput = trim((string) ($data['edad_fecha'] ?? $request->input('edad_fecha', '')));
        $agePrompt = '';
        if ($edadFechaInput !== '' && preg_match('/(\d+)/', $edadFechaInput, $ageMatch)) {
            $agePrompt = "Single small number {$ageMatch[1]} accent on front. ";
        }

        // Prompt final corto y ordenado para que FLUX no corte el cierre
        $prompt = "{$mainSubjectPrompt}{$structurePrompt}{$extrasPrompt}{$agePrompt}Studio product photo, clean background, sharp focus, full cake visible.";
        $prompt = preg_replace('/\s+/', ' ', trim((string) $prompt));
        if (mb_strlen($prompt) > 950) {
            $prompt = mb_substr($prompt, 0, 950);
        }

        try {
            $http = Http::withToken($apiToken)->timeout(90);
            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post(
                "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$model}",
                [
                    'prompt' => $prompt,
                    'steps'  => 6,
                ]
            );

            if ($response->failed()) {
                $cfMsg = $response->json('errors.0.message') ?? 'No se pudo generar la imagen con el servicio de IA.';
                return response()->json([
                    'success' => false,
                    'message' => "No se pudo generar la imagen con el servicio de IA ({$cfMsg}).",
                    'error'   => $response->json(),
                ], $response->status() ?: 500);
            }

            $imageBase64 = $response->json('result.image');
            if (!$imageBase64) {
                return response()->json([
                    'success' => false,
                    'message' => 'La respuesta de IA no incluyó una imagen válida.',
                ], 500);
            }

            $imageBinary = base64_decode($imageBase64);
            $fileName    = 'tortas/cake_' . uniqid() . '.jpg';
            Storage::disk('public')->put($fileName, $imageBinary);

            $dedicatoria     = trim((string) ($data['dedicatoria'] ?? ''));
            $basePrecio      = self::TAMANO_PRECIOS[$data['tamano']] ?? 85.00;
            $precioCalculado = round($basePrecio + max(0, $pisosNum - 1) * self::RECARGO_POR_PISO_EXTRA, 2);
            $usuarioNombre   = trim((string) ($data['usuario_nombre'] ?? ''))
                ?: (optional($request->user())->name ?: 'Cliente Diogo');

            $ocasionCorta = 'Cumpleaños';
            if (preg_match('/Ocasion:\s*([^.,]+)/i', (string) $data['tematica'], $matches)) {
                $ocasionCorta = trim($matches[1]);
            } elseif (mb_strlen((string) $data['tematica']) <= 50) {
                $ocasionCorta = trim((string) $data['tematica']);
            }

            $tituloCorto = mb_substr(
                "Torta {$ocasionCorta} · {$pisosNum} " . ($pisosNum === 1 ? 'piso' : 'pisos'),
                0,
                180
            );

            $cakeRecord = CakeDesign::create([
                'user_id'               => optional($request->user())->id,
                'usuario_nombre'        => mb_substr($usuarioNombre, 0, 120),
                'titulo'                => $tituloCorto,
                'tematica'              => mb_substr($ocasionCorta, 0, 80),
                'forma'                 => mb_substr($formaSeleccionada, 0, 60),
                'pisos'                 => $pisosNum,
                'tamano'                => mb_substr((string) $data['tamano'], 0, 60),
                'sabor'                 => mb_substr((string) $data['sabor'], 0, 100),
                'relleno'               => mb_substr((string) $data['relleno'], 0, 100),
                'especificaciones'      => $rawSpecs !== '' ? mb_substr($rawSpecs, 0, 1000) : null,
                'guide_prompt'          => $guideVisionDesc !== '' ? mb_substr($guideVisionDesc, 0, 2000) : null,
                'dedicatoria'           => $dedicatoria !== '' ? mb_substr($dedicatoria, 0, 300) : null,
                'precio'                => $precioCalculado,
                'reutilizaciones_count' => 0,
                'premio_otorgado'       => false,
                'image_url'             => mb_substr($fileName, 0, 500),
                'compartida_comunidad'  => true,
            ]);

            $formateador = app(HistorialTortaController::class);
            $imageUrl    = asset('storage/' . $fileName);

            return response()->json([
                'success'           => true,
                'image_url'         => $imageUrl,
                'cake'              => $formateador->formatearTorta($cakeRecord),
                'used_foto'         => $hasPhoto,
                'used_guia_tema'    => $hasGuidePrompt,
                'guide_description' => $guideVisionDesc !== '' ? $guideVisionDesc : null,
                'forma'             => $formaSeleccionada,
                'edad_fecha'        => $edadFechaInput !== '' ? $edadFechaInput : null,
                'dedicatoria'       => $dedicatoria !== '' ? $dedicatoria : null,
                'fecha_entrega'     => !empty($data['fecha_entrega']) ? $data['fecha_entrega'] : null,
                'prompt'            => $prompt,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al procesar la generación: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function describeGuideImageForCake(
        string $imagePath,
        string $accountId,
        string $apiToken,
        string $contexto = ''
    ): string {
        if (!file_exists($imagePath)) {
            return '';
        }

        $imageBytes = @file_get_contents($imagePath);
        if ($imageBytes === false || $imageBytes === '') {
            return '';
        }

        return $this->describeBytesForCake($imageBytes, $accountId, $apiToken, $contexto);
    }

    private function describeBytesForCake(
        string $imageBytes,
        string $accountId,
        string $apiToken,
        string $contexto = ''
    ): string {
        if ($imageBytes === '') {
            return '';
        }

        @set_time_limit(60);

        $mimeType = 'image/jpeg';
        if (extension_loaded('gd')) {
            $src = @imagecreatefromstring($imageBytes);
            if ($src) {
                $w = imagesx($src);
                $h = imagesy($src);
                $maxDim = 640;
                if ($w > $maxDim || $h > $maxDim) {
                    $scale = min($maxDim / $w, $maxDim / $h);
                    $nw = max(1, (int) round($w * $scale));
                    $nh = max(1, (int) round($h * $scale));
                    $dst = imagecreatetruecolor($nw, $nh);
                    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
                    ob_start();
                    imagejpeg($dst, null, 80);
                    $resized = ob_get_clean();
                    if ($resized !== false && $resized !== '') {
                        $imageBytes = $resized;
                        $mimeType = 'image/jpeg';
                    }
                    imagedestroy($dst);
                }
                imagedestroy($src);
            }
        }

        $contextNote = $contexto !== '' ? " for a {$contexto} cake" : " for a custom cake";
        $instruction = "Write a single short plain sentence (maximum 35 words, no bullet points or numbered lists) describing only the main subject, pose, and key visual details in this image{$contextNote} in English.";

        $http = Http::withToken($apiToken)->timeout(60);
        if (app()->environment('local')) {
            $http = $http->withoutVerifying();
        }

        try {
            $dataUri = 'data:' . $mimeType . ';base64,' . base64_encode($imageBytes);
            $res = $http->post(
                "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/@cf/mistralai/mistral-small-3.1-24b-instruct",
                [
                    'max_tokens' => 140,
                    'messages'   => [
                        [
                            'role' => 'user',
                            'content' => [
                                ['type' => 'text', 'text' => $instruction],
                                ['type' => 'image_url', 'image_url' => ['url' => $dataUri]],
                            ],
                        ],
                    ],
                ]
            );

            if ($res->failed()) {
                Log::warning('Cloudflare Mistral Vision error en extractGuidePrompt', [
                    'status' => $res->status(),
                    'body'   => $res->body(),
                ]);
                return '';
            }

            Log::info('Respuesta Mistral Vision (messages)', ['body' => $res->json()]);

            $rawDesc = trim((string) (
                $res->json('result.choices.0.message.content')
                ?? $res->json('result.response')
                ?? $res->json('result.description')
                ?? (is_string($res->json('result')) ? $res->json('result') : '')
            ));

            return $this->limpiarTextoMotivo($rawDesc, 220);
        } catch (\Throwable $e) {
            Log::warning('Excepción en Cloudflare Mistral Vision: ' . $e->getMessage());
            return '';
        }
    }
}