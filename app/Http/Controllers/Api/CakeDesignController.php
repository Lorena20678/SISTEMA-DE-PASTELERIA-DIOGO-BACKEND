<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class CakeDesignController extends Controller
{
    public function generate(Request $request)
    {
        // === [VALIDACIÓN Y CAMPOS DE ESPECIFICACIÓN] ===
        $data = $request->validate([
            'tematica'         => 'required|string',
            'forma'            => 'nullable|string',
            'tamano'           => 'required|string',
            'sabor'            => 'required|string',
            'relleno'          => 'required|string',
            'pisos'            => 'nullable|string|max:40',
            'nivel'            => 'nullable|string|max:60',
            'edad_fecha'       => 'nullable|string|max:40',
            'dedicatoria'      => 'nullable|string|max:60',
            'especificaciones' => 'nullable|string|max:300',
            'detalles'         => 'nullable|string|max:300',
            'descripcion'      => 'nullable|string|max:300',
            'foto_referencia'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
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
            'Chocolate'           => 'rich dark chocolate frosting and sponge',
            'Vainilla'            => 'classic vanilla frosting and sponge',
            'Red Velvet'          => 'red velvet frosting and sponge',
            'Lúcuma'              => 'peruvian lucuma flavored frosting and sponge',
            'Maracuyá'            => 'passion fruit flavored frosting and sponge',
            'Tres Leches'         => 'tres leches style moist sponge',
            'Zanahoria y Nueces'  => 'carrot and walnut cake',
            'Moka y Café'         => 'mocha and coffee cake',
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
            'Fútbol / Deportes'   => 'dynamic sports celebration cake with sculpted soccer accents, green turf details, energetic toppers, stars and bold creative accents',
            'Superhéroes'         => 'dramatic superhero celebration cake with bold metallic and vivid color accents, star toppers, glossy drip and eye-catching sculptural elements',
            'Infantil / Unicornios' => 'magical fantasy celebration cake with pastel and lilac tones, glossy pearls, delicate flowers or stars, toppers and rich artistic details',
            'Elegante / Bodas'    => 'luxurious haute couture wedding cake with cascading sugar flowers or orchids, delicate gold leaves, pearl garlands, fine embossed or piped relief and refined toppers',
            'Foto de referencia'  => 'elaborate showstopper celebration cake with rich frosting texture, glossy drip, pearls, floral or metallic accents and decorative toppers',
        ];

        $shapeEnglish = $shapePromptMap[$formaSeleccionada] ?? "{$formaSeleccionada} cake with matching shape on every tier";
        $sizeDesc     = $sizeMap[$data['tamano']] ?? "cake size {$data['tamano']}";
        $flavorDesc   = $flavorMap[$data['sabor']] ?? "{$data['sabor']} cake";
        $fillingDesc  = $fillingMap[$data['relleno']] ?? "{$data['relleno']} filling";
        $hasPhoto     = $request->hasFile('foto_referencia');

        $themeBoost = 'elaborate showstopper celebration cake with rich frosting texture, pearls, floral or metallic accents and decorative toppers';
        foreach ($themeBoostMap as $key => $boost) {
            if (str_contains($data['tematica'], $key)) {
                $themeBoost = $boost;
                break;
            }
        }

        // === [ALTURA POR PISOS CON FORMA CONSISTENTE EN CADA NIVEL] ===
        $pisosInput = trim((string) ($data['pisos'] ?? $request->input('pisos', '')));
        $nivelInput = trim((string) ($data['nivel'] ?? $request->input('nivel', '')));

        $tiersPrompt = '';
        if (str_contains($pisosInput, '4')) {
            $tiersPrompt = "4-tier stacked cake with every tier in the exact same {$formaSeleccionada} shape, ";
        } elseif (str_contains($pisosInput, '3')) {
            $tiersPrompt = "3-tier stacked cake with every tier in the exact same {$formaSeleccionada} shape, ";
        } elseif (str_contains($pisosInput, '2')) {
            $tiersPrompt = "2-tier stacked cake with both tiers in the exact same {$formaSeleccionada} shape, ";
        } elseif (str_contains($pisosInput, '1')) {
            $tiersPrompt = "single-tier {$formaSeleccionada} cake, ";
        } elseif (str_contains(mb_strtolower($data['tematica']), 'boda') || str_contains(mb_strtolower($data['tematica']), 'bodas')) {
            $tiersPrompt = "3-tier wedding cake with all tiers in the exact same {$formaSeleccionada} shape, ";
        }

        // === [ESPECIFICACIÓN DEL CLIENTE: PEDIDO NATURAL Y DIRECTO] ===
        $rawSpecs = trim((string) (
            $data['especificaciones']
            ?? $data['detalles']
            ?? $data['descripcion']
            ?? $request->input('especificaciones', '')
        ));

        $hasCustomSpecs     = ($rawSpecs !== '');
        $customVisualPrompt = '';

        if ($hasCustomSpecs) {
            $lower = mb_strtolower($rawSpecs);

            $keywordMap = [
                'kpop'        => 'K-pop idol aesthetic, vibrant lilac, hot pink and purple tones, stars, hearts, music accents, ',
                'guerreras'   => 'stylized female action heroines, bold outfits, vibrant colors, stars and decorative cake figures, ',
                'guerrera'    => 'stylized female action heroine, bold outfit, vibrant colors and decorative cake figure, ',
                'anime'       => 'anime style figures and decorations, vivid colors, stars and cute accents, ',
                'gamer'       => 'gaming theme, game controller, headphones or neon accents and stars, ',
                'dinosaurio'  => 'dinosaur theme, cute dinosaur figures and jungle details, ',
                'dinosaurios' => 'dinosaur theme, cute dinosaur figures and jungle details, ',
                'novia'       => 'bride figurine in the center, ',
                'novio'       => 'groom figurine in the center, ',
                'pareja'      => 'bride and groom figurines in the center, ',
                'cancha'      => 'green soccer field details on the cake, ',
                'balon'       => 'soccer ball decorations, ',
                'balones'     => 'soccer ball decorations, ',
                'trofeo'      => 'trophy decoration, ',
            ];

            $mappedHints = '';
            foreach ($keywordMap as $needle => $visualHint) {
                if (str_contains($lower, $needle)) {
                    $mappedHints .= $visualHint;
                }
            }

            $cleanSpecs = preg_replace('/[^\p{L}\p{N}\s,.-]/u', '', $rawSpecs);
            if ($cleanSpecs !== '') {
                $customVisualPrompt = "Create a beautiful decorated cake based on this request: {$cleanSpecs}. Visual details: {$mappedHints}";
            }
        }

        $levelPrompt = '';
        $nivelLower  = mb_strtolower($nivelInput);
        if (str_contains($nivelLower, 'básico') || str_contains($nivelLower, 'basico')) {
            $levelPrompt = 'clean classic bakery cake design with neat frosting and tidy presentation, ';
        } elseif (str_contains($nivelLower, 'destacado')) {
            $levelPrompt = 'elaborate celebration cake with decorative piping, pearl accents, sculpted details and eye-catching cake toppers, ';
        } else {
            $levelPrompt = 'detailed celebration cake with rich decorations, stars, accents and attractive presentation, ';
        }

        // === [EDAD, AÑOS DE ANIVERSARIO O FECHA OPCIONAL] ===
        $edadFechaInput = trim((string) ($data['edad_fecha'] ?? $request->input('edad_fecha', '')));
        $ageDatePrompt  = '';
        if ($edadFechaInput !== '' && !$hasCustomSpecs) {
            $cleanAgeDate = preg_replace('/[^\p{L}\p{N}\s\/\-.]/u', '', $edadFechaInput);
            if ($cleanAgeDate !== '') {
                $ageDatePrompt = "Topper showing '{$cleanAgeDate}'. ";
            }
        }

        $themePromptPart = $hasCustomSpecs
            ? ''
            : "Theme: {$data['tematica']}. {$themeBoost}. ";

        $photoAnglePrompt = $hasPhoto
            ? 'Three-quarter high-angle bakery view showing a wide circular top surface with a clean decorative frosting border around the top edge, '
            : '';

        // === [PROMPT FINAL] ===
        $prompt = $hasCustomSpecs
            ? "{$photoAnglePrompt}{$customVisualPrompt}{$tiersPrompt}{$shapeEnglish}, {$sizeDesc}, {$flavorDesc} with {$fillingDesc}. Full cake clearly visible from top to bottom on a clean surface, well-lit bakery photo."
            : "{$ageDatePrompt}{$tiersPrompt}{$levelPrompt}{$photoAnglePrompt}Wide angle commercial bakery photography showing the ENTIRE {$shapeEnglish} from top to bottom and left to right, with generous breathing room around all sides so nothing is cropped. {$sizeDesc}, {$flavorDesc} with {$fillingDesc}. {$themePromptPart}Consistent geometry across all tiers matching {$shapeEnglish}, whole cake and base clearly visible, dramatic warm lighting. Clean cake surface without painted personal names or written dedication text on the frosting, no garbled letters, no watermarks.";

        $accountId = config('services.cloudflare.account_id') ?? env('CLOUDFLARE_ACCOUNT_ID');
        $apiToken  = config('services.cloudflare.api_token') ?? env('CLOUDFLARE_API_TOKEN');
        $model     = '@cf/black-forest-labs/flux-1-schnell';

        if (empty($accountId) || empty($apiToken)) {
            return response()->json([
                'success' => false,
                'message' => 'Falta configurar CLOUDFLARE_ACCOUNT_ID o CLOUDFLARE_API_TOKEN en el backend.',
            ], 500);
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

            // La dedicatoria se gestiona como extra del pedido y no se estampa sobre la torta
            $dedicatoria = trim((string) ($data['dedicatoria'] ?? ''));

            if ($hasPhoto) {
                $this->composeCakeOverlay(
                    $fileName,
                    $request->file('foto_referencia')->getRealPath(),
                    $formaSeleccionada
                );
            }

            return response()->json([
                'success'     => true,
                'image_url'   => asset('storage/' . $fileName),
                'used_foto'   => $hasPhoto,
                'forma'       => $formaSeleccionada,
                'edad_fecha'  => $edadFechaInput !== '' ? $edadFechaInput : null,
                'dedicatoria' => $dedicatoria !== '' ? $dedicatoria : null,
                'prompt'      => $prompt,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al procesar la generación: ' . $e->getMessage(),
            ], 500);
        }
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

                // Tamaño circular/elíptico integrado sobre la cara superior del pastel
                $diameter = (int) round(min($cakeW, $cakeH) * 0.42);
                $targetW  = $diameter;
                $targetH  = $forma === 'Rectangular'
                    ? (int) round($diameter * 0.78)
                    : (int) round($diameter * 0.86);

                $scaledRef = imagecreatetruecolor($targetW, $targetH);
                imagealphablending($scaledRef, false);
                imagesavealpha($scaledRef, true);
                imagecopyresampled($scaledRef, $refImg, 0, 0, 0, 0, $targetW, $targetH, $refW, $refH);

                // Máscara circular/elíptica para evitar el recuadro rectangular rígido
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

                // Aro decorativo suave alrededor de la impresión circular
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