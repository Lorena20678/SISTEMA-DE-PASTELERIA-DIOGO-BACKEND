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

        if ($request->filled('q')) {
            $termino = $request->q;
            $query->where(function ($q) use ($termino) {
                $q->where('nombre', 'like', "%{$termino}%")
                  ->orWhere('descripcion', 'like', "%{$termino}%");
            });
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'precioActual' => 'nullable|numeric|min:0',
            'categoria' => 'nullable|string|max:100',
            'imagen' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        if (!isset($validated['precioActual'])) {
            $validated['precioActual'] = $validated['precio'];
        }

        if (!isset($validated['is_active'])) {
            $validated['is_active'] = true;
        }

        $product = Product::create($validated);
        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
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
            'imagen' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $product->update($validated);
        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Producto eliminado correctamente']);
    }
}