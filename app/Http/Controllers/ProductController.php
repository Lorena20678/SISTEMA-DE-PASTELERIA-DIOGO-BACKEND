<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->where('is_active', true);

        if ($request->filled('categoria') && $request->categoria !== 'Todas') {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('sabor')) {
            $query->where('sabor', $request->sabor);
        }

        if ($request->filled('precio_max') && is_numeric($request->precio_max)) {
            $maxPrecio = (float) $request->precio_max;
            $query->where(function ($sub) use ($maxPrecio) {
                $sub->where('precio', '<=', $maxPrecio)
                    ->orWhere('precioActual', '<=', $maxPrecio);
            });
        }

        if ($request->filled('q')) {
            $termino = addcslashes((string) $request->q, '%_\\');
            $query->where(function ($q) use ($termino) {
                $q->where('nombre', 'like', "%{$termino}%")
                    ->orWhere('descripcion', 'like', "%{$termino}%");
            });
        }

        $products = $query->orderByDesc('id')->get()->map(function (Product $product) {
            $product->requiere_preparacion = (bool) ($product->requiere_preparacion ?? false);
            return $product;
        });

        $activos = Product::query()
            ->where('is_active', true)
            ->get(['categoria', 'sabor', 'precio', 'precioActual']);

        $categorias = collect(['Todas'])
            ->merge($activos->pluck('categoria')->filter()->unique()->values())
            ->values();

        $sabores = $activos->pluck('sabor')->filter()->unique()->values();
        $precioMaximoDb = (float) ($activos->max(fn (Product $p) => (float) ($p->precioActual ?? $p->precio ?? 0)) ?: 200);

        return response()->json([
            'data' => $products,
            'meta' => [
                'categorias' => $categorias,
                'sabores' => $sabores,
                'precio_maximo' => max(50, (int) ceil($precioMaximoDb / 5) * 5),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'precioActual' => 'nullable|numeric|min:0',
            'categoria' => 'nullable|string|max:100',
            'sabor' => 'nullable|string|max:100',
            'imagen' => 'nullable|string',
            'requiere_preparacion' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['precioActual'] = $validated['precioActual'] ?? $validated['precio'];
        $validated['requiere_preparacion'] = $validated['requiere_preparacion'] ?? false;
        $validated['is_active'] = $validated['is_active'] ?? true;

        $product = Product::create($validated);
        $product->requiere_preparacion = (bool) ($product->requiere_preparacion ?? false);

        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        $product->requiere_preparacion = (bool) ($product->requiere_preparacion ?? false);
        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'sometimes|required|numeric|min:0',
            'precioActual' => 'nullable|numeric|min:0',
            'categoria' => 'nullable|string|max:100',
            'sabor' => 'nullable|string|max:100',
            'imagen' => 'nullable|string',
            'requiere_preparacion' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $product->update($validated);
        $product->requiere_preparacion = (bool) ($product->requiere_preparacion ?? false);

        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Producto eliminado correctamente']);
    }
}