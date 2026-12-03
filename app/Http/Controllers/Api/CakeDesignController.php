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
    /**
     * Consulta el historial de tortas compartidas/guardadas en base de datos.
     */
    public function history(Request $request)
    {
        $query = CakeDesign::query()
            ->where('compartida_comunidad', true)
            ->orderByDesc('premio_otorgado')
            ->orderByDesc('reutilizaciones_count')
            ->orderByDesc('created_at');

        if ($request->filled('tematica') && $request->tematica !== 'Todas') {
            $query->where('tematica', $request->tematica);
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('usuario_nombre', 'like', "%{$q}%")
                    ->orWhere('titulo', 'like', "%{$q}%")
                    ->orWhere('tematica', 'like', "%{$q}%")
                    ->orWhere('sabor', 'like', "%{$q}%")
                    ->orWhere('relleno', 'like', "%{$q}%")
                    ->orWhere('especificaciones', 'like', "%{$q}%");
            });
        }

        $items = $query->limit(60)->get()->map(fn (CakeDesign $cake) => $this->formatearTorta($cake));

        return response()->json([
            'success' => true,
            'data'    => $items,
        ]);
    }

    public function community(Request $request)
    {
        return $this->history($request);
    }

    public function index(Request $request)
    {
        return $this->history($request);
    }

    /**
     * Guarda una torta en el historial de base de datos.
     */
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

        return response()->json([
            'success' => true,
            'message' => 'Torta guardada en el historial',
            'data'    => $this->formatearTorta($cake),
        ], 201);
    }

    /**
     * Registra que un usuario reutilizó una torta existente y otorga/actualiza
     * el premio al creador con mayor reutilización.
     */
   public function registerReuse(Request $request, CakeDesign $cakeDesign)
{
    $cakeDesign->increment('reutilizaciones_count');
    $cakeDesign->refresh();

    $meta = 100;
    $maxReutilizaciones = (int) CakeDesign::max('reutilizaciones_count');

    $liderActual = CakeDesign::orderByDesc('reutilizaciones_count')
        ->orderByDesc('id')
        ->first();

    $ganoMeta = $cakeDesign->reutilizaciones_count >= $meta
        && $cakeDesign->reutilizaciones_count >= $maxReutilizaciones;

    if ($ganoMeta) {
        CakeDesign::where('premio_otorgado', true)->update(['premio_otorgado' => false]);
        $cakeDesign->update(['premio_otorgado' => true]);
        $cakeDesign->refresh();
    }

    return response()->json([
        'success' => true,
        'meta'    => $meta,
        'lider'   => $liderActual ? [
            'id'              => $liderActual->id,
            'usuario'         => $liderActual->usuario_nombre,
            'titulo'          => $liderActual->titulo,
            'reutilizaciones' => (int) $liderActual->reutilizaciones_count,
            'porcentaje'      => min(100, round(((int) $liderActual->reutilizaciones_count / $meta) * 100, 1)),
        ] : null,
        'data'    => $this->formatearTorta($cakeDesign),
        'premio'  => $ganoMeta ? [
            'titulo'    => '🏆 ¡Meta de 100 reutilizaciones alcanzada!',
            'beneficio' => 'Vale de S/ 15.00 de descuento para ' . $cakeDesign->usuario_nombre,
            'descuento' => 15.00,
        ] : null,
    ]);
}

    /**
     * Extrae el prompt visual apenas el cliente sube o selecciona una foto guía/referencia.
     */
    public function extractGuidePrompt(Request $request)
    {
        $request->validate([
            'foto_guia_tematica' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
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
            $contextoPart = $contexto !== '' ? "for a {$contexto} celebration" : "for a celebration";
            $guidePrompt  = "Themed cake design {$contextoPart} with cohesive color palette, matching decorative accents, stars, and neat bakery styling";
        }

        return response()->json([
            'success'      => true,
            'guide_prompt' => $guidePrompt,
            'file_name'    => $sourceName,
        ]);
    }

    public function generate(Request $request)
    {
        // === [VALIDACIÓN Y CAMPOS DE ESPECIFICACIÓN] ===
        $data = $request->validate([
            'tematica'           => 'required|string',
            'forma'              => 'nullable|string',
            'tamano'             => 'required|string',
            'sabor'              => 'required|string',
            'relleno'            => 'required|string',
            'pisos'              => 'nullable|string|max:40',
            'nivel'              => 'nullable|string|max:60',
            'edad_fecha'         => 'nullable|string|max:40',
            'dedicatoria'        => 'nullable|string|max:80',
            'especificaciones'   => 'nullable|string|max:400',
            'detalles'           => 'nullable|string|max:400',
            'descripcion'        => 'nullable|string|max:400',
            'guide_prompt'       => 'nullable|string|max:1500',
            'fecha_entrega'      => 'nullable|string|max:40',
            'usuario_nombre'     => 'nullable|string|max:120',
            'foto_referencia'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'foto_guia_tematica' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $formaSeleccionada = $data['forma'] ?? 'Redonda';

        // === [FORMA UNIFORME PARA TODOS LOS PISOS] ===
        $shapePromptMap = [
            'Redonda'     => 'round celebration cake with all tiers round and cylindrical',
            'Cuadrada'    => 'square celebration cake where every single tier is square with crisp straight sides and corners',
            'Corazón'     => 'heart-shaped celebration cake where every tier is heart-shaped',
            'Rectangular' => 'rectangular celebration cake where every single tier is rectangular with straight sides and distinct corners',
        ];

        $sizeMap = [
            'Mini'     => 'compact artisan cake for 4 to 6 people',
            'Mediana'  => 'celebration cake for 8 to 12 people',
            'Familiar' => 'large celebration cake for 16 to 20 people',
        ];

        $flavorMap = [
            'Chocolate'          => 'rich dark chocolate frosting and sponge',
            'Vainilla'           => 'classic vanilla frosting and sponge',
            'Red Velvet'         => 'red velvet frosting and sponge',
            'Lúcuma'             => 'peruvian lucuma flavored frosting and sponge',
            'Maracuyá'           => 'passion fruit flavored frosting and sponge',
            'Tres Leches'        => 'tres leches style moist sponge',
            'Zanahoria y Nueces' => 'carrot and walnut cake',
            'Moka y Café'        => 'mocha and coffee cake',
            'Naranja con Chispas' => 'orange cake with chocolate chips',
        ];

        $fillingMap = [
            'Fresa'               => 'strawberry cream filling',
            'Manjar'              => 'dulce de leche manjar blanco filling',
            'Ganache'             => 'chocolate ganache filling',
            'Oreo'                => 'cookies and cream oreo filling',
            'Fudge'               => 'rich chocolate fudge filling',
            'Crema Pastelera'     => 'pastry cream filling',
            'Nutella y Avellanas' => 'hazelnut chocolate spread filling',
            'Frutos Rojos'        => 'mixed berries filling',
            'Queso Crema'         => 'cream cheese frosting filling',
        ];

        $themeBoostMap = [
            'Cumpleaños'          => 'festive celebration cake with lively colors, decorative cake toppers, stars or thematic accents and joyful bakery presentation',
            'Boda'                => 'luxurious wedding cake with elegant floral or orchid accents, delicate gold or pearl details, fine piped relief and refined presentation',
            'Promoción'           => 'celebratory graduation and promotion cake with festive accents, stars, ribbons or metallic highlights and joyful presentation',
            'Bautizo'             => 'gentle baptism celebration cake with soft pastel tones, delicate pearls, angelic or sweet motifs and refined frosting finish',
            'Aniversario'         => 'romantic anniversary cake with warm accents, delicate hearts or floral details, gold or pearl touches and refined bakery finish',
            'Baby Shower'         => 'sweet baby shower celebration cake with soft pastel tones, cute baby or star motifs, gentle decorations and charming presentation',
            'Fútbol / Deportes'   => 'dynamic sports celebration cake with sculpted soccer accents, green turf details, energetic toppers, stars and bold creative accents',
            'Superhéroes'         => 'dramatic superhero celebration cake with bold metallic and vivid color accents, star toppers, glossy drip and eye-catching sculptural elements',
            'Infantil / Unicornios' => 'magical fantasy celebration cake with pastel and lilac tones, glossy pearls, delicate flowers or stars, toppers and rich artistic details',
            'Elegante / Bodas'    => 'luxurious haute couture wedding cake with cascading sugar flowers or orchids, delicate gold leaves, pearl garlands, fine embossed or piped relief and refined toppers',
            'Foto de referencia'  => 'elaborate showstopper celebration cake with rich frosting texture, glossy drip, pearls, floral or metallic accents and decorative toppers',
        ];

        $shapeEnglish  = $shapePromptMap[$formaSeleccionada] ?? "{$formaSeleccionada} cake with matching shape on every tier";
        $sizeDesc      = $sizeMap[$data['tamano']] ?? "cake size {$data['tamano']}";
        $flavorDesc    = $flavorMap[$data['sabor']] ?? "{$data['sabor']} cake";
        $fillingDesc   = $fillingMap[$data['relleno']] ?? "{$data['relleno']} filling";
        $hasPhoto      = $request->hasFile('foto_referencia');
        $hasThemeGuide = $request->hasFile('foto_guia_tematica');

        $themeBoost = 'elaborate showstopper celebration cake with rich frosting texture, pearls, floral or metallic accents and decorative toppers';
        foreach ($themeBoostMap as $key => $boost) {
            if (mb_strpos(mb_strtolower($data['tematica']), mb_strtolower($key)) !== false) {
                $themeBoost = $boost;
                break;
            }
        }

        // === [ALTURA POR PISOS CON FORMA CONSISTENTE EN CADA NIVEL] ===
        $pisosInput = trim((string) ($data['pisos'] ?? $request->input('pisos', '')));
        $nivelInput = trim((string) ($data['nivel'] ?? $request->input('nivel', '')));
        $tiersPrompt = '';
        $pisosNum = 1;

        if (str_contains($pisosInput, '4')) {
            $pisosNum = 4;
            $tiersPrompt = "4-tier stacked {$formaSeleccionada} cake with 4 distinct stacked tiers in the exact same {$formaSeleccionada} shape, ";
        } elseif (str_contains($pisosInput, '3')) {
            $pisosNum = 3;
            $tiersPrompt = "3-tier stacked {$formaSeleccionada} cake with 3 distinct stacked tiers in the exact same {$formaSeleccionada} shape, ";
        } elseif (str_contains($pisosInput, '2')) {
            $pisosNum = 2;
            $tiersPrompt = "2-tier stacked {$formaSeleccionada} cake with two clearly distinct stacked tiers one above the other in the exact same {$formaSeleccionada} shape, ";
        } elseif (str_contains($pisosInput, '1')) {
            $pisosNum = 1;
            $tiersPrompt = "single-tier {$formaSeleccionada} cake, ";
        } elseif (str_contains(mb_strtolower($data['tematica']), 'boda') || str_contains(mb_strtolower($data['tematica']), 'bodas')) {
            $pisosNum = 3;
            $tiersPrompt = "3-tier wedding {$formaSeleccionada} cake with 3 distinct tiers in the exact same {$formaSeleccionada} shape, ";
        } else {
            $extraido = (int) preg_replace('/\D+/', '', $pisosInput);
            if ($extraido > 0) {
                $pisosNum = $extraido;
            }
        }

        $accountId = config('services.cloudflare.account_id') ?? env('CLOUDFLARE_ACCOUNT_ID');
        $apiToken  = config('services.cloudflare.api_token') ?? env('CLOUDFLARE_API_TOKEN');
        $model     = '@cf/black-forest-labs/flux-1-schnell';

        if (empty($accountId) || empty($apiToken)) {
            return response()->json([
                'success' => false,
                'message' => 'Falta configurar CLOUDFLARE_ACCOUNT_ID o CLOUDFLARE_API_TOKEN en el backend.',
            ], 500);
        }

        // === [ESPECIFICACIÓN DEL CLIENTE Y PROMPT EXTRAÍDO DE GUÍA] ===
        $rawSpecs = trim((string) (
            $data['especificaciones']
            ?? $data['detalles']
            ?? $data['descripcion']
            ?? $request->input('especificaciones', '')
        ));
        $hasCustomSpecs  = ($rawSpecs !== '');
        $guideVisionDesc = trim((string) ($data['guide_prompt'] ?? ''));

        if ($guideVisionDesc === '' && $hasThemeGuide) {
            $guideVisionDesc = $this->describeGuideImageForCake(
                $request->file('foto_guia_tematica')->getRealPath(),
                $accountId,
                $apiToken,
                $data['tematica']
            );
        }

        if (mb_strlen($guideVisionDesc) > 280) {
            $trimmed = mb_substr($guideVisionDesc, 0, 280);
            $lastDot = mb_strrpos($trimmed, '.');
            if ($lastDot !== false && $lastDot > 110) {
                $guideVisionDesc = mb_substr($trimmed, 0, $lastDot + 1);
            } else {
                $lastSpace       = mb_strrpos($trimmed, ' ');
                $guideVisionDesc = ($lastSpace !== false ? mb_substr($trimmed, 0, $lastSpace) : $trimmed) . '.';
            }
        }

        $hasGuidePrompt = ($guideVisionDesc !== '' || $hasThemeGuide);

        $keywordMap = [
            'paw patrol'      => 'Paw Patrol rescue puppies, vehicles, paw prints, red, blue and yellow accents, ',
            'patrulla canina' => 'Paw Patrol rescue puppies, vehicles, paw prints, red, blue and yellow accents, ',
            'carritos'        => 'toy rescue cars accents, ',
            'kpop'            => 'K-pop girl group idol aesthetic, vibrant stage energy, lilac, hot pink and dark outfits with gold trim and white skirts, ',
            'guerreras'       => 'three stylized female idol heroines in dynamic confident stage poses, expressive postures, matching outfits with gold trim and white skirts, ',
            'guerrera'        => 'stylized female idol heroine in a dynamic confident pose, expressive posture and matching outfit with gold trim, ',
            '3 chicas'        => 'three stylized young female idol figures in lively dynamic poses with slight head tilts and confident stances, grouped together in the center, ',
            'tres chicas'     => 'three stylized young female idol figures in lively dynamic poses with slight head tilts and confident stances, grouped together in the center, ',
            'al medio'        => 'placed prominently in the center of the cake, ',
            'en el medio'     => 'placed prominently in the center of the cake, ',
            'brillos'         => 'sparkling edible glitter, shimmer and glossy sparkle highlights, ',
            'brillo'          => 'sparkling edible glitter, shimmer and glossy sparkle highlights, ',
            'mujer maravilla' => 'red, blue and gold heroine theme, star motifs and tiara accent, ',
            'wonder woman'    => 'red, blue and gold heroine theme, star motifs and tiara accent, ',
            'anime'           => 'anime style figures with expressive poses, vivid colors and stars, ',
            'gamer'           => 'gaming theme, controller or neon accents, ',
            'dinosaurio'      => 'cute dinosaur figures and jungle details, ',
            'dinosaurios'     => 'cute dinosaur figures and jungle details, ',
            'novia'           => 'bride figurine in a graceful pose in the center, ',
            'novio'           => 'groom figurine in a natural pose in the center, ',
            'pareja'          => 'bride and groom figurines in a romantic pose in the center, ',
            'birrete'         => 'graduation cap and celebratory accents, ',
            'bautizo'         => 'soft pastel baptism motifs and delicate details, ',
            'cancha'          => 'green soccer field details, ',
            'balon'           => 'soccer ball decorations, ',
            'balones'         => 'soccer ball decorations, ',
            'trofeo'          => 'trophy decoration, ',
        ];

        $searchCorpus = mb_strtolower($rawSpecs . ' ' . $data['tematica'] . ' ' . $guideVisionDesc);
        $mappedHints  = '';
        foreach ($keywordMap as $needle => $visualHint) {
            if (str_contains($searchCorpus, $needle) && !str_contains($mappedHints, $visualHint)) {
                $mappedHints .= $visualHint;
            }
        }
        $mappedHints = mb_substr($mappedHints, 0, 290);

        $customVisualPrompt = '';
        if ($hasCustomSpecs) {
            $cleanSpecs = preg_replace('/[^\p{L}\p{N}\s,.-]/u', '', $rawSpecs);
            $cleanSpecs = mb_substr(trim((string) $cleanSpecs), 0, 150);
            if ($cleanSpecs !== '') {
                $specsLower    = mb_strtolower($cleanSpecs);
                $extraEmphasis = '';
                if (str_contains($specsLower, '3 chicas') || str_contains($specsLower, 'tres chicas')) {
                    $extraEmphasis .= ' Three stylized female idol cake toppers in dynamic, lively poses with angled shoulders, natural movement and expressive stances in the middle of the cake, wearing dark and gold cropped jackets and white skirts.';
                }
                if (str_contains($specsLower, 'brillo') || str_contains($specsLower, 'glitter') || str_contains($specsLower, 'brillitos')) {
                    $extraEmphasis .= ' Sparkling edible glitter and shimmer highlights across the cake.';
                }
                $customVisualPrompt = "Must include: {$mappedHints}{$extraEmphasis} Note: {$cleanSpecs}. ";
            }
        }

        $themeGuidePrompt = '';
        if ($hasGuidePrompt) {
            if ($guideVisionDesc !== '') {
                $cleanGuide       = preg_replace('/[^\p{L}\p{N}\s,.-]/u', '', $guideVisionDesc);
                $themeGuidePrompt = "Reference style: {$cleanGuide} Match outfits, colors and expressive poses as cake toppers. {$mappedHints}";
            } elseif ($hasThemeGuide) {
                $themeGuidePrompt = "Match outfits, colors and lively poses from the reference photo as cake toppers. {$mappedHints}";
            }
        }

        $levelPrompt = '';
        $nivelLower  = mb_strtolower($nivelInput);
        if (str_contains($nivelLower, 'básico') || str_contains($nivelLower, 'basico')) {
            $levelPrompt = 'clean classic bakery cake design with neat frosting and tidy presentation, ';
        } elseif (str_contains($nivelLower, 'destacado')) {
            $levelPrompt = 'celebration cake with decorative piping, pearl accents, sculpted details and cake toppers, ';
        } else {
            $levelPrompt = 'detailed celebration cake with decorations, stars and attractive presentation, ';
        }

        $edadFechaInput = trim((string) ($data['edad_fecha'] ?? $request->input('edad_fecha', '')));
        $ageDatePrompt  = $edadFechaInput !== '' ? 'Decorative celebratory cake topper without text. ' : '';

        $themePromptPart = $hasGuidePrompt
            ? "{$themeGuidePrompt} {$themeBoost}. "
            : "Occasion and theme: {$data['tematica']}. {$themeBoost}. ";

        $montarFotoEnTorta = $request->boolean('montar_foto_en_torta', false);
        $photoAnglePrompt = $montarFotoEnTorta
            ? 'Three-quarter high-angle bakery view showing a wide circular top surface with a clean decorative frosting border around the top edge, '
            : '';

        $prompt = "{$customVisualPrompt}{$ageDatePrompt}{$tiersPrompt}{$levelPrompt}{$photoAnglePrompt}Full-frame wide bakery photography showing the ENTIRE {$shapeEnglish} from top to bottom and left to right with ample space around all edges so the whole cake is completely visible and never cut off. {$sizeDesc}, {$flavorDesc} with {$fillingDesc}. {$themePromptPart}Consistent geometry across all tiers matching {$shapeEnglish}, whole cake and base clearly visible, warm bakery lighting. No text, no letters, no numbers, no watermarks.";
        if (mb_strlen($prompt) > 1950) {
            $prompt = mb_substr($prompt, 0, 1950);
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

            $dedicatoria = trim((string) ($data['dedicatoria'] ?? ''));
            if ($montarFotoEnTorta && $hasPhoto) {
                $this->composeCakeOverlay(
                    $fileName,
                    $request->file('foto_referencia')->getRealPath(),
                    $formaSeleccionada
                );
            }

            $basePrecio = match ($data['tamano']) {
                'Mini'     => 45.00,
                'Familiar' => 120.00,
                default    => 85.00,
            };
            $precioCalculado = $basePrecio + max(0, $pisosNum - 1) * 45.00;
            $usuarioNombre   = trim((string) ($data['usuario_nombre'] ?? ''))
                ?: (optional($request->user())->name ?: 'Cliente Diogo');

            // Extraer la ocasión corta si 'tematica' viene con prefijo "Ocasion: ..."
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
                'guide_prompt'          => $guideVisionDesc !== '' ? mb_substr($guideVisionDesc, 0, 1500) : null,
                'dedicatoria'           => $dedicatoria !== '' ? mb_substr($dedicatoria, 0, 300) : null,
                'precio'                => $precioCalculado,
                'reutilizaciones_count' => 0,
                'premio_otorgado'       => false,
                'image_url'             => mb_substr($fileName, 0, 500),
                'compartida_comunidad'  => true,
            ]);

            $imageUrl = asset('storage/' . $fileName);

            return response()->json([
                'success'           => true,
                'image_url'         => $imageUrl,
                'cake'              => $this->formatearTorta($cakeRecord),
                'used_foto'         => $montarFotoEnTorta && $hasPhoto,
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

    private function formatearTorta(CakeDesign $cake): array
    {
        $url = $cake->image_url;
        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://') && !str_starts_with($url, '/')) {
            $url = asset('storage/' . ltrim($url, '/'));
        }

        $esTopPremio = (bool) ($cake->premio_otorgado ?? false);

        return [
            'id'               => $cake->id,
            'usuario'          => $cake->usuario_nombre,
            'titulo'           => $cake->titulo,
            'tematica'         => $cake->tematica,
            'forma'            => $cake->forma,
            'pisos'            => (int) $cake->pisos,
            'tamano'           => $cake->tamano,
            'sabor'            => $cake->sabor,
            'relleno'          => $cake->relleno,
            'especificaciones' => $cake->especificaciones ?? '',
            'guide_prompt'     => $cake->guide_prompt ?? '',
            'dedicatoria'      => $cake->dedicatoria ?? '',
            'precio'           => (float) $cake->precio,
            'reutilizaciones'  => (int) ($cake->reutilizaciones_count ?? 0),
            'es_top_premio'    => $esTopPremio,
            'premio_texto'     => $esTopPremio
                ? 'Premio Top Creador: S/ 15 de dscto. en próximo pedido'
                : '',
            'imagen'           => $url,
            'creado_en'        => optional($cake->created_at)->toIso8601String(),
        ];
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
                    }
                    imagedestroy($dst);
                }
                imagedestroy($src);
            }
        }

        $dataUriImage = 'data:image/jpeg;base64,' . base64_encode($imageBytes);
        $occasionHint = $contexto !== '' ? " The cake occasion is {$contexto}." : '';
        $visionPrompt = "Identify the character, figure, or main theme in this image and write a concise, complete single paragraph in plain English without bullet points, asterisks, or markdown formatting, describing its dominant colors, costume or signature accessories (such as stars, tiara, cape, emblems, or motifs), and overall style so they can be turned into cake decorations and toppers. End with a complete sentence and do not mention file names.{$occasionHint}";
        $visionModel = '@cf/mistralai/mistral-small-3.1-24b-instruct';

        try {
            $http = Http::withToken($apiToken)
                ->timeout(25)
                ->connectTimeout(8);
            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }

            $cleanDescription = function (string $raw): string {
                $text = str_replace(['**', '*', ' - '], ['', '', ', '], $raw);
                $text = preg_replace('/\s+/', ' ', $text);
                return trim((string) $text);
            };

            $res = $http->post(
                "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$visionModel}",
                [
                    'messages' => [
                        [
                            'role'    => 'user',
                            'content' => [
                                [
                                    'type' => 'text',
                                    'text' => $visionPrompt,
                                ],
                                [
                                    'type'      => 'image_url',
                                    'image_url' => [
                                        'url' => $dataUriImage,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'max_tokens' => 260,
                ]
            );

            if ($res->successful()) {
                Log::info('Respuesta Mistral Vision (messages)', [
                    'body' => $res->json(),
                ]);
                $desc = $cleanDescription((string) (
                    $res->json('result.response')
                    ?? $res->json('result.description')
                    ?? $res->json('result.answer')
                    ?? $res->json('result.choices.0.message.content')
                    ?? ''
                ));
                if ($desc !== '') {
                    return $desc;
                }
            } else {
                Log::warning('Cloudflare vision mistral (messages) falló', [
                    'status' => $res->status(),
                    'body'   => $res->body(),
                ]);
            }

            $resFallback = $http->post(
                "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$visionModel}",
                [
                    'image'      => $dataUriImage,
                    'prompt'     => $visionPrompt,
                    'max_tokens' => 260,
                ]
            );

            if ($resFallback->successful()) {
                Log::info('Respuesta Mistral Vision (fallback)', [
                    'body' => $resFallback->json(),
                ]);
                $desc = $cleanDescription((string) (
                    $resFallback->json('result.response')
                    ?? $resFallback->json('result.description')
                    ?? $resFallback->json('result.answer')
                    ?? $resFallback->json('result.choices.0.message.content')
                    ?? ''
                ));
                if ($desc !== '') {
                    return $desc;
                }
            } else {
                Log::warning('Cloudflare vision mistral (fallback) falló', [
                    'status' => $resFallback->status(),
                    'body'   => $resFallback->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Excepción en describeBytesForCake', [
                'error' => $e->getMessage(),
            ]);
        }

        return '';
    }

    private function composeCakeOverlay(
        string $cakeRelativePath,
        string $uploadedPhotoPath,
        string $forma
    ): void {
        if (!extension_loaded('gd')) {
            return;
        }

        $cakeFullPath = Storage::disk('public')->path($cakeRelativePath);
        if (!file_exists($cakeFullPath)) {
            return;
        }

        $cakeImg = @imagecreatefromstring(file_get_contents($cakeFullPath));
        if (!$cakeImg) {
            return;
        }

        $cakeW = imagesx($cakeImg);
        $cakeH = imagesy($cakeImg);

        if (file_exists($uploadedPhotoPath)) {
            $refImg = @imagecreatefromstring(file_get_contents($uploadedPhotoPath));
            if ($refImg) {
                $refW = imagesx($refImg);
                $refH = imagesy($refImg);

                $diameter = (int) round(min($cakeW, $cakeH) * 0.42);
                $targetW  = $diameter;
                $targetH  = $forma === 'Rectangular'
                    ? (int) round($diameter * 0.78)
                    : (int) round($diameter * 0.86);

                $scaledRef = imagecreatetruecolor($targetW, $targetH);
                imagealphablending($scaledRef, false);
                imagesavealpha($scaledRef, true);
                imagecopyresampled($scaledRef, $refImg, 0, 0, 0, 0, $targetW, $targetH, $refW, $refH);

                $maskedRef = imagecreatetruecolor($targetW, $targetH);
                imagealphablending($maskedRef, false);
                imagesavealpha($maskedRef, true);
                $transparent = imagecolorallocatealpha($maskedRef, 0, 0, 0, 127);
                imagefill($maskedRef, 0, 0, $transparent);

                $cx = ($targetW - 1) / 2.0;
                $cy = ($targetH - 1) / 2.0;
                $rx = $targetW / 2.0;
                $ry = $targetH / 2.0;

                for ($y = 0; $y < $targetH; $y++) {
                    for ($x = 0; $x < $targetW; $x++) {
                        $dx   = ($x - $cx) / $rx;
                        $dy   = ($y - $cy) / $ry;
                        $dist = sqrt(($dx * $dx) + ($dy * $dy));
                        if ($dist <= 1.0) {
                            $rgba = imagecolorat($scaledRef, $x, $y);
                            $a    = ($rgba & 0x7F000000) >> 24;
                            if ($dist > 0.96) {
                                $edgeAlpha = (int) min(127, $a + (($dist - 0.96) / 0.04) * 90);
                                $r = ($rgba >> 16) & 0xFF;
                                $g = ($rgba >> 8) & 0xFF;
                                $b = $rgba & 0xFF;
                                $col = imagecolorallocatealpha($maskedRef, $r, $g, $b, $edgeAlpha);
                                imagesetpixel($maskedRef, $x, $y, $col);
                            } else {
                                imagesetpixel($maskedRef, $x, $y, $rgba);
                            }
                        }
                    }
                }

                $dstX = (int) round(($cakeW - $targetW) / 2);
                $dstY = $forma === 'Rectangular'
                    ? (int) round($cakeH * 0.24)
                    : (int) round($cakeH * 0.22);

                imagealphablending($cakeImg, true);
                $borderColor = imagecolorallocatealpha($cakeImg, 216, 160, 224, 25);
                imagesetthickness($cakeImg, 6);
                imageellipse(
                    $cakeImg,
                    (int) round($dstX + ($targetW / 2)),
                    (int) round($dstY + ($targetH / 2)),
                    $targetW + 8,
                    $targetH + 8,
                    $borderColor
                );
                imagecopy($cakeImg, $maskedRef, $dstX, $dstY, 0, 0, $targetW, $targetH);

                imagedestroy($maskedRef);
                imagedestroy($scaledRef);
                imagedestroy($refImg);
            }
        }

        imagejpeg($cakeImg, $cakeFullPath, 93);
        imagedestroy($cakeImg);
    }
}