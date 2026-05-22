<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AuditLog;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;

/**
 * AdminDashboardController
 *
 * Recolecta estadísticas reales para el panel principal.
 * Usa consultas optimizadas (sin N+1) para las tarjetas del Dashboard.
 */
final class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            // Conteos generales
            'total_products'    => Product::count(),
            'total_categories'  => Category::count(),
            'total_users'       => User::count(),

            // Alerta: productos sin stock (destacado en rojo)
            'total_stock'       => Product::sum('stock'),
            'out_of_stock'      => Product::where('stock', '<=', 0)->count(),
            'total_sales'       => \App\Models\Order::sum('total_amount'),


            // Usuarios registrados en los últimos 30 días
            'new_users_30d'     => User::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        // Productos con stock bajo (≤ 5 unidades) para alerta en dashboard
        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->where('is_active', true)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        // Log de actividad reciente (Auditoría Global)
        $recentLogs = AuditLog::with('user')
            ->latest()
            ->limit(10)
            ->get();


        return view('admin.dashboard', compact('stats', 'lowStockProducts', 'recentLogs'));
    }
}
