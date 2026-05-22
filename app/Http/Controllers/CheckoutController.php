<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ActivityLog;
use App\Services\WompiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    protected WompiService $wompiService;

    public function __construct(WompiService $wompiService)
    {
        $this->wompiService = $wompiService;
    }

    /**
     * Inicia el proceso de pago con Wompi.
     */
    public function initiate(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        
        // ── VERIFICACIÓN DE STOCK PREVIA ─────────────────────────────────────
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if (!$product || $product->stock < $item['quantity']) {
                return redirect()->route('cart.index')
                    ->with('error', "Lo sentimos, el producto \"{$item['name']}\" no tiene stock suficiente.");
            }
        }

        // URL a la que regresará Wompi tras el pago
        $returnUrl = route('checkout.callback');

        $paymentUrl = $this->wompiService->createPaymentLink((float)$total, $returnUrl);

        if ($paymentUrl) {
            return redirect()->away($paymentUrl);
        }

        return back()->with('error', 'No pudimos conectar con la pasarela de pagos. Por favor, intenta más tarde.');
    }

    /**
     * Callback de Wompi.
     */
    public function callback(Request $request)
    {
        // Wompi redirige aquí con parámetros en la URL (como ID de transacción)
        // Por simplicidad, asumiremos éxito si llegamos aquí, 
        // pero en producción se debería validar el webhook o consultar la API.
        
        $status = $request->get('status', 'success'); // Wompi suele enviar el estado

        if ($status === 'success' || !$request->has('status')) {
            
            try {
                $order = DB::transaction(function () use ($request) {
                    $cart = session()->get('cart', []);
                    if (empty($cart)) throw new \Exception('Carrito vacío al procesar orden.');

                    $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

                    // 1. Crear Orden
                    $order = Order::create([
                        'user_id'      => Auth::id(),
                        'total_amount' => $total,
                        'status'       => 'processing',
                        'payment_id'   => $request->get('idTransaccion'),
                    ]);

                    // 2. Procesar Items y Stock
                    foreach ($cart as $id => $item) {
                        $product = Product::lockForUpdate()->find($id);

                        if (!$product || $product->stock < $item['quantity']) {
                            throw new \Exception("Stock insuficiente para: {$item['name']}");
                        }

                        // Crear Item
                        OrderItem::create([
                            'order_id'   => $order->id,
                            'product_id' => $product->id,
                            'quantity'   => $item['quantity'],
                            'price'      => $item['price'],
                        ]);

                        // Reducir Stock
                        $product->decrement('stock', $item['quantity']);
                    }

                    // 3. Auditoría Avanzada
                    \App\Models\AuditLog::record(
                        'transaction',
                        'checkout_completed',
                        "Venta exitosa - Orden #{$order->id}",
                        [
                            'order_id' => $order->id,
                            'total'    => $total,
                            'items_count' => count($cart),
                            'payment_id' => $request->get('idTransaccion')
                        ]
                    );

                    return $order;

                });

                // Vaciar carrito tras éxito
                session()->forget('cart');

                return view('checkout.status', [
                    'success' => true,
                    'message' => '¡Pago realizado con éxito! Tu pedido está siendo procesado.',
                    'transactionId' => $request->get('idTransaccion')
                ]);

            } catch (\Exception $e) {
                Log::error('[Checkout] Error en transacción: ' . $e->getMessage());
                return view('checkout.status', [
                    'success' => false,
                    'message' => 'Error al procesar el inventario: ' . $e->getMessage(),
                    'transactionId' => $request->get('idTransaccion')
                ]);
            }
        }

        return view('checkout.status', [
            'success' => false,
            'message' => 'Hubo un problema con tu pago. Por favor, intenta de nuevo.',
            'transactionId' => $request->get('idTransaccion')
        ]);
    }
}

