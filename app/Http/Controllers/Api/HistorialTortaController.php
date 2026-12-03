<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CakeDesign;
use Illuminate\Http\Request;

class HistorialTortaController extends Controller
{
    private const META_REUTILIZACIONES = 100;

    /**
     * Consulta el historial de tortas compartidas/guardadas en base de datos,
     * junto con el líder actual, porcentaje hacia la meta, categorías y datos de premio.
     */
    public function index(Request $request)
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

        $liderActual = CakeDesign::query()
            ->where('compartida_comunidad', true)
            ->where('reutilizaciones_count', '>', 0)
            ->orderByDesc('reutilizaciones_count')
            ->orderByDesc('id')
            ->first();

        $reutilizacionesLider = $liderActual ? (int) $liderActual->reutilizaciones_count : 0;
        $porcentajeMeta = min(
            100,
            max(0, (int) round(($reutilizacionesLider / self::META_REUTILIZACIONES) * 100))
        );

        $categoriasDb = CakeDesign::query()
            ->where('compartida_comunidad', true)
            ->whereNotNull('tematica')
            ->where('tematica', '!=', '')
            ->distinct()
            ->orderBy('tematica')
            ->pluck('tematica')
            ->values();

        $categorias = collect(['Todas'])->merge($categoriasDb)->unique()->values();

        return response()->json([
            'success' => true,
            'meta_reutilizaciones' => self::META_REUTILIZACIONES,
            'porcentaje_meta' => $porcentajeMeta,
            'categorias' => $categorias,
            'lider' => $liderActual ? [
                'id' => $liderActual->id,
                'usuario' => $liderActual->usuario_nombre,
                'titulo' => $liderActual->titulo,
                'reutilizaciones' => $reutilizacionesLider,
            ] : null,
            'data' => $items,
        ]);
    }

    public function history(Request $request)
    {
        return $this->index($request);
    }

    public function community(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Registra que un usuario reutilizó una torta existente y actualiza
     * el premio al creador al llegar a la meta.
     */
    public function registerReuse(Request $request, CakeDesign $cakeDesign)
    {
        $cakeDesign->increment('reutilizaciones_count');
        $cakeDesign->refresh();

        $meta = self::META_REUTILIZACIONES;
        $maxReutilizaciones = (int) CakeDesign::max('reutilizaciones_count');

        $liderActual = CakeDesign::query()
            ->where('compartida_comunidad', true)
            ->orderByDesc('reutilizaciones_count')
            ->orderByDesc('id')
            ->first();

        $ganoMeta = $cakeDesign->reutilizaciones_count >= $meta
            && $cakeDesign->reutilizaciones_count >= $maxReutilizaciones;

        if ($ganoMeta) {
            CakeDesign::where('premio_otorgado', true)->update(['premio_otorgado' => false]);
            $cakeDesign->update(['premio_otorgado' => true]);
            $cakeDesign->refresh();
        }

        $reutilizacionesLider = $liderActual ? (int) $liderActual->reutilizaciones_count : 0;

        return response()->json([
            'success' => true,
            'meta' => $meta,
            'meta_reutilizaciones' => $meta,
            'porcentaje_meta' => min(100, max(0, (int) round(($reutilizacionesLider / $meta) * 100))),
            'lider' => $liderActual ? [
                'id' => $liderActual->id,
                'usuario' => $liderActual->usuario_nombre,
                'titulo' => $liderActual->titulo,
                'reutilizaciones' => $reutilizacionesLider,
                'porcentaje' => min(100, round(($reutilizacionesLider / $meta) * 100, 1)),
            ] : null,
            'data' => $this->formatearTorta($cakeDesign),
            'premio' => $ganoMeta ? [
                'titulo' => '🏆 ¡Meta de ' . $meta . ' reutilizaciones alcanzada!',
                'beneficio' => 'Vale de S/ 15.00 de descuento para ' . $cakeDesign->usuario_nombre,
                'descuento' => 15.00,
            ] : null,
        ]);
    }

    public function formatearTorta(CakeDesign $cake): array
    {
        $url = $cake->image_url;
        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://') && !str_starts_with($url, '/')) {
            $url = asset('storage/' . ltrim($url, '/'));
        }

        $reutilizaciones = (int) ($cake->reutilizaciones_count ?? 0);
        $premioDesbloqueado = (bool) ($cake->premio_otorgado ?? false) || $reutilizaciones >= self::META_REUTILIZACIONES;
        $pisos = (int) ($cake->pisos ?? 1);
        $precio = (float) ($cake->precio ?? 0);

        return [
            'id' => $cake->id,
            'usuario' => $cake->usuario_nombre,
            'titulo' => $cake->titulo,
            'tematica' => $cake->tematica,
            'forma' => $cake->forma,
            'pisos' => $pisos,
            'pisos_texto' => $pisos === 1 ? '1 piso' : "{$pisos} pisos",
            'tamano' => $cake->tamano,
            'sabor' => $cake->sabor,
            'relleno' => $cake->relleno,
            'especificaciones' => $cake->especificaciones ?? '',
            'guide_prompt' => $cake->guide_prompt ?? '',
            'dedicatoria' => $cake->dedicatoria ?? '',
            'precio' => $precio,
            'precio_formateado' => 'S/ ' . number_format($precio, 2, '.', ''),
            'reutilizaciones' => $reutilizaciones,
            'es_top_premio' => $premioDesbloqueado,
            'premio_desbloqueado' => $premioDesbloqueado,
            'etiqueta_premio' => $premioDesbloqueado ? 'Meta ' . self::META_REUTILIZACIONES . ' alcanzada' : null,
            'descripcion_premio' => $premioDesbloqueado ? 'Vale S/ 15 dscto. en próximo pedido' : null,
            'premio_texto' => $premioDesbloqueado
                ? 'Premio Top Creador: S/ 15 de dscto. en próximo pedido'
                : '',
            'imagen' => $url,
            'creado_en' => optional($cake->created_at)->toIso8601String(),
        ];
    }
}