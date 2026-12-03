<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private const DELIVERY_FEE = 10.00;
    private const MIN_CUSTOM_DAYS = 14;

    private function calcularResumenItems(array $items): array
    {
        $subtotal = 0.0;
        $tienePersonalizada = false;
        $tieneParaHornear = false;
        $itemsPreparados = [];

        foreach ($items as $item) {
            $cantidad = max(1, (int) ($item['cantidad'] ?? $item['quantity'] ?? 1));
            $rawId = $item['id'] ?? $item['productoId'] ?? null;
            $productId = is_numeric($rawId) ? (int) $rawId : null;

            $productoDb = $productId ? Product::find($productId) : null;
            $precioUnitario = $productoDb
                ? (float) ($productoDb->precioActual ?? $productoDb->precio ?? $productoDb->price ?? 0)
                : (float) ($item['precioActual'] ?? $item['precio'] ?? $item['price'] ?? 0);

            $nombreProducto = $productoDb
                ? ($productoDb->nombre ?? $productoDb->name ?? ($item['nombre'] ?? $item['name'] ?? 'Producto'))
                : ($item['nombre'] ?? $item['name'] ?? 'Producto');

            $itemSubtotal = round($precioUnitario * $cantidad, 2);
            $subtotal += $itemSubtotal;

            if (!empty($item['es_personalizada']) || !empty($item['esPersonalizada']) || (($item['tipo'] ?? '') === 'personalizada')) {
                $tienePersonalizada = true;
            }
            if (!empty($item['requiere_preparacion']) || !empty($item['requierePreparacion']) || (($item['estado'] ?? '') === 'a_preparar')) {
                $tieneParaHornear = true;
            }

            $itemsPreparados[] = [
                'product_id'   => $productId,
                'product_name' => $nombreProducto,
                'unit_price'   => round($precioUnitario, 2),
                'quantity'     => $cantidad,
                'subtotal'     => $itemSubtotal,
            ];
        }

        $subtotal = round($subtotal, 2);
        $deliveryFee = self::DELIVERY_FEE;
        $totalPrice = round($subtotal + $deliveryFee, 2);

        $tiempoEstimado = match (true) {
            $tienePersonalizada => 'Pedido programado (Mínimo ' . self::MIN_CUSTOM_DAYS . ' días de anticipación)',
            $tieneParaHornear => '3 - 5 Horas (Se horneará y decorará al momento)',
            default => '30 - 45 Minutos (Stock listo para envío inmediato)',
        };

        $minScheduledDate = $tienePersonalizada
            ? now()->addDays(self::MIN_CUSTOM_DAYS)->toDateString()
            : null;

        return [
            'subtotal'                => $subtotal,
            'delivery_fee'            => $deliveryFee,
            'total_price'             => $totalPrice,
            'is_custom_order'         => $tienePersonalizada,
            'requires_baking'         => $tieneParaHornear,
            'min_scheduled_date'      => $minScheduledDate,
            'estimated_delivery_text' => $tiempoEstimado,
            'items_preparados'        => $itemsPreparados,
        ];
    }

    public function preview(Request $request)
    {
        $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.cantidad' => 'nullable|integer|min:1',
            'items.*.quantity' => 'nullable|integer|min:1',
        ]);

        $resumen = $this->calcularResumenItems($request->items);

        return response()->json([
            'success'                 => true,
            'subtotal'                => $resumen['subtotal'],
            'delivery_fee'            => $resumen['delivery_fee'],
            'total_price'             => $resumen['total_price'],
            'is_custom_order'         => $resumen['is_custom_order'],
            'requires_baking'         => $resumen['requires_baking'],
            'min_scheduled_date'      => $resumen['min_scheduled_date'],
            'estimated_delivery_text' => $resumen['estimated_delivery_text'],
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user() ?? auth('sanctum')->user();

        $request->merge([
            'customer_email' => $request->customer_email ?: ($user ? $user->email : null),
            'customer_name'  => $request->customer_name ?: ($user ? $user->name : null),
        ]);

        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_email'   => 'required|email|max:255',
            'delivery_address' => 'nullable|string|max:255',
            'delivery_date'    => 'nullable|date',
            'scheduled_date'   => 'nullable|date',
            'payment_method'   => 'required|string|max:100',
            'ai_generation_id' => 'nullable|integer',
            'items'            => 'required|array|min:1',
            'items.*.cantidad' => 'nullable|integer|min:1',
            'items.*.quantity' => 'nullable|integer|min:1',
        ]);

        return DB::transaction(function () use ($request, $user) {
            $resumen = $this->calcularResumenItems($request->items);
            $transactionId = 'TXN-' . strtoupper(bin2hex(random_bytes(3)));

            $deliveryDate = $request->input('delivery_date')
                ?: ($resumen['is_custom_order'] ? $request->input('scheduled_date') : null);

            $order = Order::create([
                'user_id'          => $user ? $user->id : null,
                'customer_name'    => $request->customer_name,
                'customer_phone'   => $request->customer_phone,
                'customer_email'   => $request->customer_email,
                'delivery_address' => $request->input('delivery_address'),
                'delivery_date'    => $deliveryDate,
                'subtotal'         => $resumen['subtotal'],
                'delivery_fee'     => $resumen['delivery_fee'],
                'total_price'      => $resumen['total_price'],
                'payment_method'   => $request->payment_method,
                'status'           => 'paid',
                'transaction_id'   => $transactionId,
                'ai_generation_id' => $request->input('ai_generation_id'),
            ]);

            foreach ($resumen['items_preparados'] as $itemData) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $itemData['product_id'],
                    'product_name' => $itemData['product_name'],
                    'unit_price'   => $itemData['unit_price'],
                    'quantity'     => $itemData['quantity'],
                    'subtotal'     => $itemData['subtotal'],
                ]);
            }

            return response()->json([
                'status'                  => 'success',
                'message'                 => '¡Pago procesado correctamente! Su pedido ha sido registrado.',
                'order'                   => $order->load('items'),
                'is_custom_order'         => $resumen['is_custom_order'],
                'requires_baking'         => $resumen['requires_baking'],
                'min_scheduled_date'      => $resumen['min_scheduled_date'],
                'estimated_delivery_text' => $resumen['estimated_delivery_text'],
            ], 201);
        });
    }

    public function index()
    {
        return response()->json(Order::with('items')->orderBy('created_at', 'desc')->get());
    }

    public function misPedidos(Request $request)
    {
        $user = $request->user() ?? auth('sanctum')->user();

        if (!$user) {
            return response()->json(['message' => 'No autenticado.'], 401);
        }

        $orders = Order::where('user_id', $user->id)
            ->with('items')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }
}