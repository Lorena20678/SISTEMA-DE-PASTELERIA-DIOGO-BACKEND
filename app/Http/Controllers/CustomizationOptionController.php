<?php

namespace App\Http\Controllers;

use App\Models\CustomizationOption;
use Illuminate\Http\Request;

class CustomizationOptionController extends Controller
{
    public function index()
    {
        return response()->json(CustomizationOption::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string',
            'name' => 'required|string',
            'extra_price' => 'nullable|numeric|min:0',
        ]);

        $option = CustomizationOption::create($validated);
        return response()->json($option, 201);
    }

    public function show(CustomizationOption $customizationOption)
    {
        return response()->json($customizationOption);
    }

    public function update(Request $request, CustomizationOption $customizationOption)
    {
        $customizationOption->update($request->all());
        return response()->json($customizationOption);
    }

    public function destroy(CustomizationOption $customizationOption)
    {
        $customizationOption->delete();
        return response()->json(['message' => 'Opción eliminada correctamente']);
    }
}