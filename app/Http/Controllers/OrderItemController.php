<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'nullable|integer|min:1',
        ]);

        $query = OrderItem::query()->with('product');

        if (!empty($validated['order_id'])) {
            $query->where('order_id', $validated['order_id']);
        }

        return response()->json($query->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        return response()->json([
            'message' => 'Los ítems se registran al crear un pedido en orders.',
        ], 405);
    }

    public function show(OrderItem $orderItem)
    {
        $orderItem->load('product');

        return response()->json($orderItem);
    }

    public function update(Request $request, OrderItem $orderItem)
    {
        return response()->json([
            'message' => 'Actualización de ítems no habilitada directamente.',
        ], 405);
    }

    public function destroy(OrderItem $orderItem)
    {
        return response()->json([
            'message' => 'Eliminación de ítems no habilitada directamente.',
        ], 405);
    }
}