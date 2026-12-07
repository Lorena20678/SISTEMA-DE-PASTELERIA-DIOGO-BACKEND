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

        $pisosInput   = trim((string) ($validated['pisos'] ?? '1 piso'));
        $tamanoInput  = trim((string) ($validated['tamano'] ?? 'Mediana'));
        $tematica     = strtolower(trim((string) ($validated['tematica'] ?? 'cumpleanos')));
        $prompt       = strtolower(trim((string) ($validated['guide_prompt'] ?? '')));

        $pisosNum   = max(1, (int) preg_replace('/\D+/', '', $pisosInput) ?: 1);
        $basePrecio = self::TAMANO_PRECIOS[$tamanoInput] ?? 85.00;
        $precio     = round($basePrecio + max(0, $pisosNum - 1) * self::RECARGO_POR_PISO_EXTRA, 2);

        $sugerencias = $this->sugerenciasPorContexto($prompt, $tematica);

        return response()->json([
            'success'     => true,
            'precio'      => $precio,
            'sugerencias' => $sugerencias,
        ]);
    }

    private function sugerenciasPorContexto(string $texto, string $tematica = 'cumpleanos'): array
    {
        $t = strtolower("{$texto} {$tematica}");

        return match (true) {
            str_contains($t, 'bts')
                || str_contains($t, 'army')
                || str_contains($t, 'kpop')
                || str_contains($t, 'k-pop')
                || str_contains($t, 'korean')
                || str_contains($t, 'seven')
                || str_contains($t, 'idol')
                || str_contains($t, 'group')
                || str_contains($t, 'band')
                || str_contains($t, 'singers')
                || str_contains($t, 'stage')
                => [
                    'Agregar mariposas plateadas',
                    'Agregar corazón coreano',
                    'Agregar perlitas comestibles',
                    'Agregar la palabra ARMY',
                    'Agregar ARMY bombs',
                    'Agregar notas musicales',
                    'Agregar degradado de color',
                    'Agregar rosetas de crema en el borde',
                ],
            str_contains($t, 'futbol') || str_contains($t, 'fútbol') || str_contains($t, 'soccer') || str_contains($t, 'player') || str_contains($t, 'jersey') || str_contains($t, 'haaland')
                => [
                    'Agregar cancha verde arriba',
                    'Agregar pelota de fútbol',
                    'Agregar número de camiseta',
                    'Agregar trofeo dorado',
                    'Agregar bolitas dulces en los bordes',
                    'Agregar estrellas decorativas',
                ],
            str_contains($t, 'minion') || str_contains($t, 'minio')
                => [
                    'Agregar lentes o overol amarillo y azul',
                    'Agregar estrellitas y confeti dulce',
                    'Agregar baño chorreado',
                    'Agregar galletas o dulces alrededor',
                    'Agregar bordes bien decorados',
                ],
            str_contains($t, 'paw patrol') || str_contains($t, 'patrulla') || str_contains($t, 'puppy') || str_contains($t, 'dog')
                => [
                    'Agregar huellitas y huesitos dulces',
                    'Agregar colores rojo, azul y amarillo',
                    'Agregar estrellas de colores',
                    'Agregar bolitas dulces en los bordes',
                    'Agregar bordes prolijos',
                ],
            str_contains($t, 'dino') || str_contains($t, 'dinosaur')
                => [
                    'Agregar hojitas verdes y selva',
                    'Agregar huellas de dinosaurio',
                    'Agregar estrellas y tonos verdes',
                    'Agregar bolitas dulces en los bordes',
                    'Agregar bordes bien acabados',
                ],
            str_contains($t, 'princess') || str_contains($t, 'princesa') || str_contains($t, 'unicorn')
                => [
                    'Agregar coronita o estrellas doradas',
                    'Agregar perlas dulces en los bordes',
                    'Agregar tonos pastel o lilas',
                    'Agregar flores dulces alrededor',
                    'Agregar bordes delicados',
                ],
            $tematica === 'boda' || str_contains($t, 'wedding') || str_contains($t, 'bride')
                => [
                    'Agregar flores blancas y doradas',
                    'Agregar perlas dulces en los bordes',
                    'Agregar brillos suaves',
                    'Agregar bordes elegantes',
                ],
            $tematica === 'promocion' || str_contains($t, 'graduation')
                => [
                    'Agregar birrete o cinta de promoción',
                    'Agregar detalles dorados',
                    'Agregar estrellas festivas',
                    'Agregar bordes prolijos',
                ],
            $tematica === 'baby_shower' || $tematica === 'baby-shower' || str_contains($t, 'baby')
                => [
                    'Agregar estrellitas y nubecitas',
                    'Agregar tonos celestes o rosados suaves',
                    'Agregar bolitas dulces en los bordes',
                    'Agregar acabado tierno y limpio',
                ],
            default
                => [
                    'Agregar estrellas y brillos',
                    'Agregar bolitas dulces en los bordes',
                    'Agregar baño chorreado en los pisos',
                    'Agregar mariposas',
                    'Agregar corazones',
                    'Agregar rosetas de crema en el borde',
                ],
        };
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
            'user_id'              => optional($request->user())->id,
            'usuario_nombre'       => mb_substr($usuarioNombre, 0, 120),
            'titulo'               => mb_substr((string) $validated['titulo'], 0, 180),
            'tematica'             => mb_substr((string) ($validated['tematica'] ?? 'Cumpleaños'), 0, 80),
            'forma'                => mb_substr((string) ($validated['forma'] ?? 'Redonda'), 0, 60),
            'pisos'                => $validated['pisos'] ?? 1,
            'tamano'               => mb_substr((string) ($validated['tamano'] ?? 'Mediana'), 0, 60),
            'sabor'                => mb_substr((string) $validated['sabor'], 0, 100),
            'relleno'              => mb_substr((string) $validated['relleno'], 0, 100),
            'especificaciones'     => isset($validated['especificaciones']) ? mb_substr((string) $validated['especificaciones'], 0, 1000) : null,
            'guide_prompt'         => isset($validated['guide_prompt']) ? mb_substr((string) $validated['guide_prompt'], 0, 2000) : null,
            'dedicatoria'          => isset($validated['dedicatoria']) ? mb_substr((string) $validated['dedicatoria'], 0, 300) : null,
            'precio'               => $validated['precio'] ?? 85.00,
            'reutilizaciones_count' => 0,
            'premio_otorgado'      => false,
            'image_url'            => mb_substr((string) $validated['image_url'], 0, 500),
            'compartida_comunidad' => $validated['compartida_comunidad'] ?? true,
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
            'nota_cliente'       => 'nullable|string|max:80',
        ]);

        $accountId = config('services.cloudflare.account_id') ?? env('CLOUDFLARE_ACCOUNT_ID');
        $apiToken  = config('services.cloudflare.api_token') ?? env('CLOUDFLARE_API_TOKEN');

        if (empty($accountId) || empty($apiToken)) {
            return response()->json([
                'success' => false,
                'message' => 'Falta configurar CLOUDFLARE_ACCOUNT_ID o CLOUDFLARE_API_TOKEN en el backend.',
            ], 500);
        }

        $imageBytes  = null;
        $sourceName  = 'imagen_guia.jpg';
        $contexto    = trim((string) ($request->input('contexto') ?? ''));
        $notaCliente = trim((string) ($request->input('nota_cliente') ?? ''));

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

        $analisis = $this->analizarImagenParaTorta($imageBytes, $accountId, $apiToken, $contexto, $sourceName, $notaCliente);

        if ($analisis['description'] === '') {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo obtener una descripción de la imagen. Revisa storage/logs/laravel.log.',
            ], 502);
        }

        $sugerencias = !empty($analisis['suggestions'])
            ? $analisis['suggestions']
            : $this->sugerenciasPorContexto(
                trim("{$analisis['description']} {$notaCliente}"),
                strtolower($contexto)
            );

        return response()->json([
            'success'        => true,
            'guide_prompt'   => $analisis['description'],
            'tema'           => $analisis['tema'],
            'paleta'         => $analisis['paleta'],
            'elementos'      => $analisis['elementos'],
            'personas_count' => $analisis['personas_count'],
            'sugerencias'    => $sugerencias,
            'sugerencias_en' => $analisis['suggestions_en'],
            'file_name'      => $sourceName,
        ]);
    }

    private function valorComoTexto(mixed $valor): string
    {
        if (is_string($valor) || is_numeric($valor)) {
            return (string) $valor;
        }
        if (is_array($valor)) {
            $partes = [];
            foreach ($valor as $item) {
                $txt = $this->valorComoTexto($item);
                if ($txt !== '') {
                    $partes[] = $txt;
                }
            }
            return implode(', ', $partes);
        }
        return '';
    }

    private function limpiarTextoMotivo(mixed $texto, int $maxChars = 240): string
    {
        $raw = $this->valorComoTexto($texto);
        if ($raw === '') {
            return '';
        }
        $limpio = preg_replace('/\*+/', '', $raw);
        $limpio = preg_replace('/\b\d+\)\s*|\b\d+\.\s*/u', ' ', (string) $limpio);
        $limpio = preg_replace('/\s+/', ' ', trim((string) $limpio));
        $limpio = preg_replace('/[^\p{L}\p{N}\s,.\-:]/u', '', (string) $limpio);
        $limpio = trim((string) $limpio);
        $limpio = preg_replace('/\b(against|on|with|in front of)\s+(a|an|the)?\s*[a-z\s-]{1,25}\s+background\b/i', '', (string) $limpio);
        $limpio = preg_replace('/\bfor a\s+[a-z\s]+\s+cake design\.?/i', '', (string) $limpio);
        $limpio = preg_replace('/\s+/', ' ', trim((string) $limpio, " .,"));

        if (mb_strlen($limpio) > $maxChars) {
            $cortado = mb_substr($limpio, 0, $maxChars);
            $ultimoEspacio = mb_strrpos($cortado, ' ');
            $limpio = $ultimoEspacio !== false ? mb_substr($cortado, 0, $ultimoEspacio) : $cortado;
        }

        return trim($limpio, " .,");
    }

    private function limpiarDecoracionParaImagen(string $texto): string
    {
        $limpio = preg_replace('/\b(bts|k-?pop|idol|celebrity|group of [a-z0-9\s-]+|leather jackets?|suits?|son los chicos de[^\s,.]*)\b/i', ' ', $texto);
        $limpio = preg_replace('/\s+/', ' ', trim((string) $limpio, " .,"));
        return $limpio;
    }

    private function traducirPaletaAEn(string $paletaEs): string
    {
        $limpia = mb_strtolower(trim($paletaEs), 'UTF-8');
        if ($limpia === '') {
            return '';
        }

        $mapaColores = [
            'dorado'    => 'gold',
            'dorada'    => 'gold',
            'oro'       => 'gold',
            'blanco'    => 'white',
            'blanca'    => 'white',
            'plateado'  => 'silver',
            'plateada'  => 'silver',
            'lila'      => 'lilac',
            'morado'    => 'purple',
            'morada'    => 'purple',
            'rosado'    => 'pink',
            'rosa'      => 'pink',
            'celeste'   => 'light blue',
            'azul'      => 'blue',
            'rojo'      => 'red',
            'verde'     => 'green',
            'amarillo'  => 'yellow',
            'chocolate' => 'chocolate brown',
            'cafe'      => 'brown',
            'café'      => 'brown',
            'crema'     => 'ivory cream',
            'marfil'    => 'ivory',
            'negro'     => 'black',
        ];

        $traducida = strtr($limpia, $mapaColores);
        $traducida = preg_replace('/\s+y\s+/u', ' and ', (string) $traducida);
        return $this->limpiarTextoMotivo($traducida, 120);
    }

    private function traducirMotivoAEn(string $motivoEs): string
    {
        $texto = trim($motivoEs);
        if ($texto === '') {
            return '';
        }

        $diccionario = [
            '/^(quiero que (est[ée]|salga|tenga|haya)|que (est[ée]|salga|tenga)|me gustar[ií]a que (est[ée]|salga))\s+/ui' => '',
            '/((la\s+novia\s+y\s+el\s+novio|el\s+novio\s+y\s+la\s+novia|novios?).*(bes[aá]ndose|un\s+beso)|d[aá]ndose\s+un\s+beso|bes[aá]ndose|un\s+beso\s+rom[aá]ntico)/ui' => 'a wedding cake topper of a man groom in a dark suit and a woman bride in a white wedding dress sharing a kiss',
            '/el\s+novio\s+cargando\s+a\s+la\s+novia|novio\s+cargando\s+a\s+la\s+novia|cargando\s+a\s+la\s+novia\s+en\s+brazos|cargada\s+en\s+brazos/ui' => 'a man groom in a dark suit carrying a woman bride in a white wedding dress in his arms',
            '/(el\s+novio\s+y\s+la\s+novia|la\s+novia\s+y\s+el\s+novio|novios|pareja)\s+abrazad[oa]s?/ui' => 'a man groom in a dark suit and a woman bride in a white wedding dress embracing lovingly',
            '/abrazados\s+con\s+cari[ñn]o|abrazados/ui' => 'hugging warmly side by side with arms around each other',
            '/tomados\s+de\s+la\s+mano|de\s+la\s+mano/ui' => 'holding hands',
            '/mir[aá]ndose\s+con\s+cari[ñn]o|mir[aá]ndose/ui' => 'looking lovingly at each other',
            '/novio\s+y\s+novia|los\s+novios/ui' => 'a man groom in a dark suit and a woman bride in a white wedding dress',
            '/gradu[aá]ndose|de\s+promoci[oó]n/ui' => 'graduation celebration',
            '/birrete\s+y\s+diploma|birrete|diploma/ui' => 'graduation cap and diploma',
            '/soplando\s+velas|velas\s+de\s+cumplea[ñn]os/ui' => 'blowing out candles',
            '/brindando|con\s+copas/ui' => 'toasting in celebration',
            '/bailando/ui' => 'dancing joyfully',
            '/con\s+globos|globos/ui' => 'with balloons',
            '/con\s+confeti|confeti/ui' => 'with confetti',
            '/cargando\s+al\s+beb[ée]|con\s+el\s+beb[ée]\s+en\s+brazos/ui' => 'holding the baby gently',
            '/biber[oó]n|mamadera/ui' => 'baby bottle',
            '/sonajero/ui' => 'baby rattle',
            '/zapatitos\s+de\s+beb[ée]|escarpines/ui' => 'baby booties',
            '/osito\s+de\s+peluche|osito/ui' => 'cute teddy bear',
            '/angelito/ui' => 'little cherub',
            '/paloma\s+blanca|paloma/ui' => 'white dove',
            '/con\s+su\s+perrito|con\s+un\s+perrito|perrito/ui' => 'with a cute puppy',
            '/con\s+su\s+gatito|con\s+un\s+gatito|gatito/ui' => 'with a cute kitten',
            '/jugando\s+f[úu]tbol|f[úu]tbol/ui' => 'playing soccer',
            '/flores\s+de\s+hortensia|hortensias/ui' => 'hydrangea flowers',
            '/rosas\s+blancas/ui' => 'white roses',
            '/rosas\s+rojas/ui' => 'red roses',
            '/flores\s+naturales|flores/ui' => 'flowers',
            '/hojas\s+verdes|follaje/ui' => 'greenery leaves',
            '/encaje\s+comestible|encaje/ui' => 'edible lace',
            '/perlas\s+comestibles|perlas/ui' => 'edible pearls',
            '/mariposas/ui' => 'butterflies',
            '/corazones/ui' => 'hearts',
            '/estrellas/ui' => 'stars',
            '/detalles\s+dorados|dorado/ui' => 'gold accents',
            '/detalles\s+plateados|plateado/ui' => 'silver accents',
            '/lazo|cinta/ui' => 'ribbon',
        ];

        foreach ($diccionario as $patron => $reemplazo) {
            $texto = (string) preg_replace($patron, $reemplazo, $texto);
        }

        $texto = (string) preg_replace('/\s+/', ' ', trim($texto));
        return $this->limpiarTextoMotivo($texto, 240);
    }

    private function normalizarForma(string $forma): string
    {
        $limpia = mb_strtolower(trim($forma), 'UTF-8');
        $limpia = strtr($limpia, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
        ]);

        if (str_contains($limpia, 'rectang')) {
            return 'rectangular';
        }
        if (str_contains($limpia, 'cuadr')) {
            return 'square';
        }
        if (str_contains($limpia, 'coraz')) {
            return 'heart';
        }
        return 'round';
    }

    private function construirGeometriaTorta(string $forma, int $pisos): string
    {
        $tipoForma = $this->normalizarForma($forma);

        $shapeWord = match ($tipoForma) {
            'square'      => 'square',
            'heart'       => 'heart-shaped',
            'rectangular' => 'rectangular',
            default       => 'round',
        };

        $boardWord = match ($tipoForma) {
            'square'      => 'square cake board in a matching color',
            'rectangular' => 'rectangular cake board in a matching color',
            default       => 'round cake board in a matching color',
        };

        $detalleForma = match ($tipoForma) {
            'rectangular' => 'with straight sides and sharp rectangular corners',
            'square'      => 'with straight sides and crisp 90-degree corners',
            'heart'       => 'with defined heart contours',
            default       => 'with smooth cylindrical sides',
        };

        if ($pisos <= 1) {
            return "1-tier {$shapeWord} cake {$detalleForma}, resting on a {$boardWord}";
        }

        if ($pisos === 2) {
            return "2-tier {$shapeWord} cake with 2 distinct stacked layers (bottom layer and top layer), {$detalleForma}, resting on a {$boardWord}";
        }

        if ($pisos === 3) {
            return "3-tier {$shapeWord} cake with 3 distinct stacked layers (bottom layer, middle layer, top layer), {$detalleForma}, resting on a {$boardWord}";
        }

        return "{$pisos}-tier {$shapeWord} cake with {$pisos} distinct stacked layers, {$detalleForma}, resting on a {$boardWord}";
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'tematica'               => 'required|string',
            'ocasion'                => 'nullable|string|max:60',
            'modo_motivo'            => 'nullable|in:foto,especificar',
            'motivo_especificado'    => 'nullable|string|max:300',
            'motivo_especificado_en' => 'nullable|string|max:300',
            'forma'                  => 'nullable|string',
            'forma_en'               => 'nullable|string|max:60',
            'forma_detalle'          => 'nullable|string|max:300',
            'instruccion_forma'      => 'nullable|string|max:400',
            'tamano'                 => 'required|string',
            'sabor'                  => 'required|string',
            'relleno'                => 'required|string',
            'pisos'                  => 'nullable|max:40',
            'nivel'                  => 'nullable|string|max:60',
            'edad_fecha'             => 'nullable|string|max:40',
            'dedicatoria'            => 'nullable|string|max:80',
            'especificaciones'       => 'nullable|string|max:400',
            'especificaciones_en'    => 'nullable|string|max:500',
            'detalles'               => 'nullable|string|max:400',
            'descripcion'            => 'nullable|string|max:400',
            'guide_prompt'           => 'nullable|string|max:2000',
            'paleta'                 => 'nullable|string|max:120',
            'estilo_acabado'         => 'nullable|string|max:180',
            'densidad'               => 'nullable|in:sencilla,recargada',
            'tema'                   => 'nullable|string|max:80',
            'nota_cliente'           => 'nullable|string|max:80',
            'elementos'              => 'nullable|string|max:300',
            'fecha_entrega'          => 'nullable|string|max:40',
            'usuario_nombre'         => 'nullable|string|max:120',
            'foto_referencia'        => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
            'foto_guia_tematica'     => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
        ]);

        $formaSeleccionada = trim((string) ($data['forma'] ?? 'Redonda'));
        if ($formaSeleccionada === '') {
            $formaSeleccionada = 'Redonda';
        }
        $tipoForma = $this->normalizarForma($formaSeleccionada);

        $ocasionCorta = trim((string) ($data['ocasion'] ?? ''));
        if ($ocasionCorta === '') {
            $ocasionCorta = 'Cumpleaños';
            if (preg_match('/Ocasion:\s*([^.,]+)/i', (string) $data['tematica'], $matches)) {
                $ocasionCorta = trim($matches[1]);
            } elseif (mb_strlen((string) $data['tematica']) <= 50) {
                $ocasionCorta = trim((string) $data['tematica']);
            }
        }

        $esCumpleanos = str_contains(mb_strtolower($ocasionCorta, 'UTF-8'), 'cumple');
        $modoMotivo   = $esCumpleanos ? 'foto' : (($data['modo_motivo'] ?? 'especificar') === 'foto' ? 'foto' : 'especificar');

        $motivoEspecificado = $this->limpiarTextoMotivo($data['motivo_especificado'] ?? '', 240);
        $motivoEnInput      = $this->limpiarDecoracionParaImagen(
            $this->limpiarTextoMotivo($data['motivo_especificado_en'] ?? '', 240)
        );
        $motivoTraducidoEn  = $this->limpiarDecoracionParaImagen(
            $this->traducirMotivoAEn($motivoEspecificado)
        );
        $motivoEspecificadoEn = $motivoEnInput !== '' ? $motivoEnInput : $motivoTraducidoEn;

        $sizeMap = [
            'Mini'     => 'compact cake',
            'Pequeña'  => 'compact cake',
            'Mediana'  => 'medium-sized cake',
            'Grande'   => 'large cake',
            'Familiar' => 'large cake',
        ];

        $texturaMap = [
            'Chocolate'                   => 'rich chocolate ganache frosting',
            'Vainilla'                    => 'smooth vanilla buttercream',
            'Red Velvet'                  => 'cream cheese frosting',
            'Lúcuma'                      => 'creamy lucuma frosting',
            'Maracuyá'                    => 'glossy passion fruit glaze frosting',
            'Tres Leches'                 => 'whipped cream frosting',
            'Zanahoria y Nueces'          => 'textured cream cheese frosting',
            'Moka y Café'                 => 'mocha buttercream',
            'Naranja con Chispas'         => 'citrus buttercream',
            'Buttercream'                 => 'smooth buttercream frosting',
            'Fondant'                     => 'smooth matte fondant',
            'Chantilly Cremoso'           => 'soft whipped chantilly cream frosting',
            'Merengue Italiano'           => 'glossy Italian meringue frosting',
            'Ganache de Chocolate Blanco' => 'silky white chocolate ganache',
            'Drip con Macarons y Dulces'  => 'glossy drip glaze with macarons and candies',
        ];

        $sizeDesc = $sizeMap[$data['tamano']] ?? 'bakery cake';
        $textura  = $texturaMap[$data['sabor']] ?? "{$data['sabor']} frosting";

        $hasPhoto      = $request->hasFile('foto_referencia');
        $hasThemeGuide = $request->hasFile('foto_guia_tematica');

        $pisosInput = trim((string) ($data['pisos'] ?? $request->input('pisos', '')));
        $pisosNum = 1;
        if (preg_match('/([1-6])/', $pisosInput, $pMatch)) {
            $pisosNum = max(1, min(6, (int) $pMatch[1]));
        } elseif (str_contains(mb_strtolower($ocasionCorta), 'boda')) {
            $pisosNum = 3;
        }

        $geometriaPrompt = $this->construirGeometriaTorta($formaSeleccionada, $pisosNum);
        $instruccionFormaExtra = ($tipoForma === 'rectangular' || $tipoForma === 'square')
            ? ($this->limpiarTextoMotivo($data['instruccion_forma'] ?? '', 240) . ' ')
            : '';

        $accountId = config('services.cloudflare.account_id') ?? env('CLOUDFLARE_ACCOUNT_ID');
        $apiToken  = config('services.cloudflare.api_token') ?? env('CLOUDFLARE_API_TOKEN');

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
        $especificacionesEn = $this->limpiarDecoracionParaImagen(
            $this->limpiarTextoMotivo($data['especificaciones_en'] ?? '', 400)
        );
        $guideVisionDesc = $this->limpiarTextoMotivo($data['guide_prompt'] ?? '', 320);

        if ($modoMotivo === 'foto' && $guideVisionDesc === '' && $hasThemeGuide) {
            $guideFile = $request->file('foto_guia_tematica');
            $analisisFallback = $this->analizarImagenParaTorta(
                @file_get_contents($guideFile->getRealPath()) ?: '',
                $accountId,
                $apiToken,
                $ocasionCorta,
                $guideFile->getClientOriginalName(),
                trim((string) ($data['nota_cliente'] ?? ''))
            );
            $guideVisionDesc = $analisisFallback['description'];
        }

        $hasGuidePrompt = ($modoMotivo === 'foto' && ($guideVisionDesc !== '' || $hasThemeGuide));
        $tieneFoto      = ($hasGuidePrompt || ($modoMotivo === 'foto' && $hasPhoto));

        $paletaRaw     = trim((string) ($data['paleta'] ?? ''));
        $paletaTrad    = $this->traducirPaletaAEn($paletaRaw);
        $paleta        = $paletaTrad !== '' ? $paletaTrad : $this->limpiarTextoMotivo($paletaRaw, 120);
        $estiloAcabado = $this->limpiarTextoMotivo($data['estilo_acabado'] ?? '', 180);
        $densidad      = ($data['densidad'] ?? 'sencilla') === 'recargada' ? 'recargada' : 'sencilla';
        $elementos     = $this->limpiarDecoracionParaImagen(
            $this->limpiarTextoMotivo($data['elementos'] ?? '', 200)
        );

        $acabadoLower  = mb_strtolower($estiloAcabado . ' ' . ($data['estilo_acabado'] ?? ''));
        $esMinimalista = str_contains($acabadoLower, 'minimalist') || str_contains($acabadoLower, 'clean smooth');
        $esDrip        = str_contains($acabadoLower, 'drip');
        $esOmbre       = str_contains($acabadoLower, 'ombr') || str_contains($acabadoLower, 'degrad');

        $extraColorHint = '';
        if (str_contains(mb_strtolower($paleta), 'gold')) {
            $extraColorHint = ', with clearly visible gold accents and golden ombré shading';
        }

        $colores = $paleta !== ''
            ? "Color palette of {$paleta}{$extraColorHint}, paired with {$textura}"
            : "Festive color theme with {$textura}";

        $extraKeywordMap = [
            'micrófono'            => 'decorative edible microphone accents, ',
            'microfono'            => 'decorative edible microphone accents, ',
            'notas musicales'      => 'sculpted musical note toppers and sugar notes on the sides, ',
            'nota musical'         => 'sculpted musical note toppers and sugar notes on the sides, ',
            'palabra army'         => 'decorative fondant stars and accents, ',
            'ballena azul'         => 'cute blue fondant whale accent, ',
            'army bombs'           => 'decorative purple star and sphere accents, ',
            'cancha verde'         => 'textured green top border with white lines, ',
            'pelota de fútbol'     => 'decorative fondant ball accents, ',
            'pelota de futbol'     => 'decorative fondant ball accents, ',
            'número de camiseta'   => 'decorative number emblem accent, ',
            'trofeo dorado'        => 'gold decorative accents, ',
            'estrellas'            => 'star toppers on thin picks and edible star sprinkles around the cake, ',
            'brillos'              => 'edible shimmer and metallic luster accents, ',
            'bolitas dulces'       => 'abundant clusters of glossy sugar pearls and spheres of varied sizes around the base and borders, ',
            'perlitas'             => 'clusters of glossy edible pearls along the base and tiers, ',
            'perlas'               => 'rich clusters of lustrous edible pearls and spheres along the base and borders, ',
            'baño chorreado'       => 'thick glossy drip glaze cascading naturally over the top edge and down the sides, ',
            'bordes'               => 'detailed piped borders and pearl trim on every tier, ',
            'flores'               => 'flowers clustered around the sides and top edge, ',
            'mariposa'             => 'delicate edible butterflies on the sides and top, ',
            'corazon'              => 'fondant heart accents and mini heart toppers, ',
            'corazón'              => 'fondant heart accents and mini heart toppers, ',
            'rosetas'              => 'layered piped cream rosettes and textured border details, ',
            'degradado'            => 'smooth color gradient with layered frosting accents, ',
            'escenario'            => 'festive spotlight-style studio lighting and decorative accents, ',
            'birrete'              => 'celebration topper accents, ',
            'colores que combinen' => 'harmonious festive color accents across the cake, ',
        ];

        $extrasPrompt = '';
        $textoParaKeywords = trim("{$rawSpecs} " . ($modoMotivo === 'especificar' ? $motivoEspecificado : ''));
        if ($textoParaKeywords !== '') {
            $specsLower = mb_strtolower($textoParaKeywords);
            $extraHints = '';
            foreach ($extraKeywordMap as $needle => $visualHint) {
                if (str_contains($specsLower, $needle) && !str_contains($extraHints, $visualHint)) {
                    $extraHints .= $visualHint;
                }
            }
            if ($extraHints !== '') {
                $extrasPrompt = "Decorated with: {$extraHints}";
            }
        }

        $motivoLibreEn = $modoMotivo === 'especificar' ? $motivoEspecificadoEn : '';
        $focoUsuarioPrompt = $motivoLibreEn !== ''
            ? "Featuring prominently on the cake: {$motivoLibreEn}. "
            : '';

        $partesDecor = array_filter([
            $motivoLibreEn,
            $especificacionesEn,
            $elementos,
        ]);

        if (!empty($partesDecor)) {
            $decorTexto = 'Decorated with: ' . implode(', ', $partesDecor)
                . ($densidad === 'recargada'
                    ? ', with flowers and pearls clustered on the sides and edges without hiding the tiers. '
                    : ($esMinimalista ? '. ' : ', with tasteful accents matching the palette. '));
        } elseif ($extrasPrompt !== '') {
            $decorTexto = $extrasPrompt;
        } else {
            $decorTexto = $esMinimalista
                ? 'Clean presentation with subtle accents. '
                : 'Decorated with tasteful accents matching the cake palette. ';
        }

        $edadFechaInput = trim((string) ($data['edad_fecha'] ?? $request->input('edad_fecha', '')));
        $dedicatoria    = trim((string) ($data['dedicatoria'] ?? ''));
        $agePrompt = '';
        if ($edadFechaInput !== '' && preg_match('/(\d+)/', $edadFechaInput, $ageMatch)) {
            $agePrompt = "A prominent decorative number {$ageMatch[1]} cake topper on top. ";
        }

        $acabadoBase = $estiloAcabado !== '' ? $estiloAcabado : 'smooth frosting';
        if ($esOmbre && !str_contains(mb_strtolower($acabadoBase), 'ombr')) {
            $acabadoBase .= ', smooth ombré color gradient across tiers';
        }

        if ($esMinimalista) {
            $acabadoPrompt = $densidad === 'recargada'
                ? "{$acabadoBase}, smooth clean frosting walls without drip glaze, lavishly adorned with abundant decorative accents, pearls, and toppers. "
                : "{$acabadoBase}, smooth clean frosting walls without drip glaze, minimal and refined with sparse accents. ";
        } elseif ($esDrip) {
            $acabadoPrompt = $densidad === 'recargada'
                ? "{$acabadoBase}, lavishly decorated with abundant details, accents, and rich ornamentation across the cake. "
                : "{$acabadoBase}, tasteful and neat decorative accents. ";
        } else {
            $acabadoPrompt = $densidad === 'recargada'
                ? "{$acabadoBase}, richly decorated with flowers and pearls along the sides and borders. "
                : "{$acabadoBase}, balanced and neat decorative accents. ";
        }

        $extraTresPisos = $pisosNum === 3
            ? "Must have 3 separate stacked tiers (lower base tier, middle tier, upper tier) clearly visible from bottom to top. "
            : '';

        $prompt = "Bakery showcase photo of a {$geometriaPrompt}, {$sizeDesc}. "
            . $extraTresPisos
            . $instruccionFormaExtra
            . $focoUsuarioPrompt
            . "{$colores}. "
            . $acabadoPrompt
            . $decorTexto
            . ($tieneFoto ? "Leave space on the front and top center for decorative toppers. " : '')
            . $agePrompt
            . "Warm celebration lighting, rich depth, sharp focus. "
            . "Exactly {$pisosNum} " . ($pisosNum === 1 ? 'tier' : 'tiers') . " in total, full cake in frame from bottom board to top. "
            . "Pastry art only, no text, no letters, no logos.";

        $prompt = preg_replace('/\s+/', ' ', trim((string) $prompt));
        if (mb_strlen($prompt) > 1250) {
            $prompt = mb_substr($prompt, 0, 1250);
        }

        Log::info('FLUX_PROMPT', ['prompt' => $prompt]);

        $imageModels = [
            ['id' => '@cf/black-forest-labs/flux-1-schnell', 'payload' => ['prompt' => $prompt, 'steps' => 8]],
        ];

        try {
            $imageBase64 = null;
            $usedModel   = null;
            $lastError   = 'No se pudo generar la imagen con el servicio de IA.';

            foreach ($imageModels as $candidate) {
                $http = Http::withToken($apiToken)->timeout(110);
                if (app()->environment('local')) {
                    $http = $http->withoutVerifying();
                }

                $response = $http->post(
                    "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$candidate['id']}",
                    $candidate['payload']
                );

                if ($response->successful() && $response->json('result.image')) {
                    $imageBase64 = $response->json('result.image');
                    $usedModel   = $candidate['id'];
                    break;
                }

                $lastError = $response->json('errors.0.message') ?? $lastError;
                Log::warning("Modelo {$candidate['id']} falló o no devolvió imagen, probando siguiente.", [
                    'status' => $response->status(),
                    'error'  => $lastError,
                ]);
            }

            if (!$imageBase64) {
                return response()->json([
                    'success' => false,
                    'message' => "No se pudo generar la imagen con el servicio de IA ({$lastError}).",
                ], 502);
            }

            $imageBinary = base64_decode($imageBase64);
            $fileName    = 'tortas/cake_' . uniqid() . '.jpg';
            Storage::disk('public')->put($fileName, $imageBinary);

            $basePrecio      = self::TAMANO_PRECIOS[$data['tamano']] ?? 85.00;
            $precioCalculado = round($basePrecio + max(0, $pisosNum - 1) * self::RECARGO_POR_PISO_EXTRA, 2);

            $usuarioNombre   = trim((string) ($data['usuario_nombre'] ?? ''))
                ?: (optional($request->user())->name ?: 'Cliente Diogo');

            $tituloCorto = mb_substr(
                "Torta {$ocasionCorta} · {$pisosNum} " . ($pisosNum === 1 ? 'piso' : 'pisos'),
                0,
                180
            );

            $motivoGuardado = $modoMotivo === 'foto'
                ? ($guideVisionDesc !== '' ? $guideVisionDesc : null)
                : ($motivoEspecificado !== '' ? $motivoEspecificado : null);

            $cakeRecord = CakeDesign::create([
                'user_id'              => optional($request->user())->id,
                'usuario_nombre'       => mb_substr($usuarioNombre, 0, 120),
                'titulo'               => $tituloCorto,
                'tematica'             => mb_substr($ocasionCorta, 0, 80),
                'forma'                => mb_substr($formaSeleccionada, 0, 60),
                'pisos'                => $pisosNum,
                'tamano'               => mb_substr((string) $data['tamano'], 0, 60),
                'sabor'                => mb_substr((string) $data['sabor'], 0, 100),
                'relleno'              => mb_substr((string) $data['relleno'], 0, 100),
                'especificaciones'     => $rawSpecs !== '' ? mb_substr($rawSpecs, 0, 1000) : null,
                'guide_prompt'         => $motivoGuardado !== null ? mb_substr($motivoGuardado, 0, 2000) : null,
                'dedicatoria'          => $dedicatoria !== '' ? mb_substr($dedicatoria, 0, 300) : null,
                'precio'               => $precioCalculado,
                'reutilizaciones_count' => 0,
                'premio_otorgado'      => false,
                'image_url'            => mb_substr($fileName, 0, 500),
                'compartida_comunidad' => true,
            ]);

            $formateador = app(HistorialTortaController::class);
            $imageUrl    = asset('storage/' . $fileName);

            return response()->json([
                'success'           => true,
                'image_url'         => $imageUrl,
                'cake'              => $formateador->formatearTorta($cakeRecord),
                'used_model'        => $usedModel,
                'used_foto'         => $hasPhoto,
                'used_guia_tema'    => $hasGuidePrompt,
                'modo_motivo'       => $modoMotivo,
                'guide_description' => $motivoGuardado,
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

    private function analizarImagenParaTorta(
        string $imageBytes,
        string $accountId,
        string $apiToken,
        string $contexto = '',
        string $sourceName = '',
        string $notaCliente = ''
    ): array {
        $vacio = [
            'description'    => '',
            'suggestions'    => [],
            'suggestions_en' => (object) [],
            'tema'           => '',
            'paleta'         => '',
            'elementos'      => [],
            'personas_count' => 0,
        ];

        if ($imageBytes === '') {
            return $vacio;
        }

        @set_time_limit(60);

        $mimeType = 'image/jpeg';
        if (extension_loaded('gd')) {
            $src = @imagecreatefromstring($imageBytes);
            if ($src) {
                $w = imagesx($src);
                $h = imagesy($src);
                $maxDim = 768;
                if ($w > $maxDim || $h > $maxDim) {
                    $scale = min($maxDim / $w, $maxDim / $h);
                    $nw = max(1, (int) round($w * $scale));
                    $nh = max(1, (int) round($h * $scale));
                    $dst = imagecreatetruecolor($nw, $nh);
                    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
                    ob_start();
                    imagejpeg($dst, null, 85);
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

        $nota = trim($notaCliente);
        $instruction = 'You help design a custom cake from this reference image. Reply ONLY with valid JSON using exactly these keys: '
            . '"tema" (short English theme name such as "K-pop boy band", "soccer" or "Minions"; if unsure give the genre or vibe), '
            . '"paleta" (3 colors in English strongly associated with this theme, ignoring the clothing and background colors of the photo, for example "lavender purple, soft pink, silver"), '
            . '"elementos" (array of 4 short English cake-decoration phrases tied to the theme, for example "silver edible butterflies"), '
            . '"suggestions" (array of 5 to 6 objects like {"es":"Agregar mariposas plateadas","en":"silver edible butterflies"} where "es" is a short everyday Spanish phrase starting with "Agregar " and "en" is its English visual description for an image generator), '
            . '"personas_count" (integer, number of people clearly visible). '
            . 'NEVER describe clothing, poses or the background.'
            . ($nota !== '' ? ' The customer says this image is about: ' . $nota . '.' : '');

        $visionModels = [
            '@cf/mistralai/mistral-small-3.1-24b-instruct',
        ];

        $dataUri = 'data:' . $mimeType . ';base64,' . base64_encode($imageBytes);

        foreach ($visionModels as $visionModel) {
            try {
                $http = Http::withToken($apiToken)->timeout(60);
                if (app()->environment('local')) {
                    $http = $http->withoutVerifying();
                }

                $res = $http->post(
                    "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$visionModel}",
                    [
                        'max_tokens' => 450,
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
                    Log::warning("Cloudflare Vision error en {$visionModel}", [
                        'status' => $res->status(),
                        'body'   => $res->body(),
                    ]);
                    continue;
                }

                $rawContent = trim($this->valorComoTexto(
                    $res->json('result.choices.0.message.content')
                    ?? $res->json('result.response')
                    ?? $res->json('result')
                ));

                $jsonTexto = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $rawContent);
                if (preg_match('/\{.*\}/s', (string) $jsonTexto, $m)) {
                    $decoded = json_decode($m[0], true);
                    if (is_array($decoded) && (!empty($decoded['tema']) || !empty($decoded['description']))) {
                        $tema   = $this->limpiarTextoMotivo($decoded['tema'] ?? '', 80);
                        $paleta = $this->limpiarTextoMotivo($decoded['paleta'] ?? '', 120);

                        $elementos = [];
                        if (!empty($decoded['elementos']) && is_array($decoded['elementos'])) {
                            foreach ($decoded['elementos'] as $el) {
                                $elLimpio = $this->limpiarTextoMotivo($el, 60);
                                if ($elLimpio !== '') {
                                    $elementos[] = $elLimpio;
                                }
                            }
                        }
                        $elementos = array_slice($elementos, 0, 4);

                        $sugs   = [];
                        $sugsEn = [];
                        if (!empty($decoded['suggestions']) && is_array($decoded['suggestions'])) {
                            foreach ($decoded['suggestions'] as $s) {
                                if (is_array($s)) {
                                    $es = trim((string) preg_replace('/\*+/', '', $this->valorComoTexto($s['es'] ?? '')));
                                    $en = trim((string) preg_replace('/\*+/', '', $this->valorComoTexto($s['en'] ?? '')));
                                } else {
                                    $es = trim((string) preg_replace('/\*+/', '', $this->valorComoTexto($s)));
                                    $en = '';
                                }
                                if ($es === '') {
                                    continue;
                                }
                                $es = mb_substr($es, 0, 65);
                                $sugs[] = $es;
                                if ($en !== '') {
                                    $sugsEn[$es] = mb_substr($en, 0, 120);
                                }
                            }
                        }

                        $desc = $tema !== '' ? $tema : $this->limpiarTextoMotivo($decoded['description'] ?? '', 120);
                        if ($desc !== '' && $paleta !== '') {
                            $desc .= ", colors {$paleta}";
                        }

                        if ($desc !== '') {
                            return [
                                'description'    => $desc,
                                'suggestions'    => array_slice($sugs, 0, 7),
                                'suggestions_en' => (object) $sugsEn,
                                'tema'           => $tema,
                                'paleta'         => $paleta,
                                'elementos'      => $elementos,
                                'personas_count' => (int) ($decoded['personas_count'] ?? 0),
                            ];
                        }
                    }
                }

                $limpio = $this->limpiarTextoMotivo($rawContent, 160);
                if ($limpio !== '') {
                    $vacio['description'] = $limpio;
                    $vacio['tema']        = $limpio;
                    return $vacio;
                }
            } catch (\Throwable $e) {
                Log::warning("Excepción en Vision ({$visionModel}): " . $e->getMessage());
            }
        }

        $pistaContexto = trim("{$nota} {$contexto}");
        $fallbackDesc = $nota !== '' ? $this->limpiarTextoMotivo($nota, 80) : 'Custom reference theme';
        $vacio['description'] = $fallbackDesc !== '' ? $fallbackDesc : 'Custom reference theme';
        $vacio['suggestions'] = $this->sugerenciasPorContexto($pistaContexto, strtolower($contexto));
        $vacio['tema']        = $nota;
        return $vacio;
    }
}