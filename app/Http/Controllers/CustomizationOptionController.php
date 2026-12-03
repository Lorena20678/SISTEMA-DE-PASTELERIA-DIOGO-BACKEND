<?php

namespace App\Http\Controllers;

use App\Models\CustomizationOption;
use Illuminate\Http\Request;

class CustomizationOptionController extends Controller
{
    public function index(Request $request)
    {
        $query = CustomizationOption::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $options = $query->orderBy('category')->orderBy('id')->get();

        return response()->json($options);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:100',
            'name' => 'required|string|max:255',
            'extra_price' => 'nullable|numeric|min:0',
        ]);

        $validated['extra_price'] = $validated['extra_price'] ?? 0;

        $option = CustomizationOption::create($validated);

        return response()->json($option, 201);
    }

    public function show(CustomizationOption $customizationOption)
    {
        return response()->json($customizationOption);
    }

    public function update(Request $request, CustomizationOption $customizationOption)
    {
        $validated = $request->validate([
            'category' => 'sometimes|required|string|max:100',
            'name' => 'sometimes|required|string|max:255',
            'extra_price' => 'nullable|numeric|min:0',
        ]);

        $customizationOption->update($validated);

        return response()->json($customizationOption);
    }

    public function destroy(CustomizationOption $customizationOption)
    {
        $customizationOption->delete();

        return response()->json(['message' => 'Opción eliminada correctamente']);
    }
}