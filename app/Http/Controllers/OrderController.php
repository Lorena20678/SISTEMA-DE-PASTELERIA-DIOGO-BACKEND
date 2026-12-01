<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $user = auth('sanctum')->user();

        $request->merge([
            'customer_email' => $request->customer_email ?: ($user ? $user->email : null),
            'customer_name'  => $request->customer_name ?: ($user ? $user->name : null),
        ]);

        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_email'   => 'required|email',
            'delivery_address' => 'required|string|max:255',
            'payment_method'   => 'required|string',
            'subtotal'         => 'required|numeric',
            'total_price'      => 'required|numeric',
            'items'            => 'required|array|min:1'
        ]);

        return DB::transaction(function () use ($request, $user) {
            $fakeTransactionId = 'TXN-' . strtoupper(bin2hex(random_bytes(3)));

            $order = Order::create([
                'user_id'          => $user ? $user->id : null,
                'customer_name'    => $request->customer_name,
                'customer_email'   => $request->customer_email,
                'customer_phone'   => $request->customer_phone,
                'delivery_address' => $request->delivery_address,
                'subtotal'         => $request->subtotal,
                'delivery_fee'     => 10.00,
                'total_price'      => $request->total_price,
                'payment_method'   => $request->payment_method,
                'status'           => 'paid',
                'transaction_id'   => $fakeTransactionId
            ]);

            foreach ($request->items as $item) {
                $precioUnitario = $item['precioActual'] ?? $item['precio'] ?? $item['price'] ?? 0;
                $cantidad       = $item['cantidad'] ?? $item['quantity'] ?? 1;
                $nombreProducto = $item['nombre'] ?? $item['name'] ?? 'Producto';
                
                $rawId     = $item['id'] ?? $item['productoId'] ?? null;
                $productId = is_numeric($rawId) ? $rawId : null;

                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $productId,
                    'product_name' => $nombreProducto,
                    'unit_price'   => $precioUnitario,
                    'quantity'     => $cantidad,
                    'subtotal'     => $precioUnitario * $cantidad
                ]);
            }

            return response()->json([
                'status'  => 'success',
                'message' => '¡Pago procesado correctamente! Su pedido ha sido registrado.',
                'order'   => $order
            ], 201);
        });
    }

    public function index()
    {
        return response()->json(Order::with('items')->orderBy('created_at', 'desc')->get());
    }

    // Método que faltaba para el historial en el perfil
    public function misPedidos(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with('items')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }
}