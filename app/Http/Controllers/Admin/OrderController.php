<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Lista de todos los pedidos.
     */
    public function index(): View
    {
        $orders = Order::with('user', 'items.product')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Actualiza el estado de un pedido.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        \App\Models\AuditLog::record(
            'transaction',
            'order_status_updated',
            "Cambio de estado: {$oldStatus} → {$request->status} (Orden #{$order->id})",
            [
                'order_id'   => $order->id,
                'old_status' => $oldStatus,
                'new_status' => $request->status
            ]
        );


        return back()->with('success', "Estado de la orden #{$order->id} actualizado.");
    }
}
