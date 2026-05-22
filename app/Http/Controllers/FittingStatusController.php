<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Jobs\ProcessVirtualFittingJob;
use App\Models\VirtualFitting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

final class FittingStatusController extends Controller
{
    /**
     * GET /mi-cuenta/notificaciones — Vista de historial completo.
     */
    public function index()
    {
        $notifications = VirtualFitting::with('product')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['completed', 'failed'])
            ->orderByDesc('updated_at')
            ->paginate(15);

        return view('account.notifications', compact('notifications'));
    }

    /**
     * GET /fitting/poll — Polling de notificaciones en tiempo real.
     * Devuelve JSON con fittings completados o fallidos recientemente
     * que el usuario aún no ha "visto" (notified_at IS NULL).
     */
    public function poll(): JsonResponse
    {
        $user = Auth::user();

        $news = VirtualFitting::with('product:id,name,slug')
            ->where('user_id', $user->id)
            ->whereIn('status', ['completed', 'failed'])
            ->whereNull('notified_at')
            ->orderByDesc('updated_at')
            ->limit(10)
            ->get(['id', 'status', 'product_id', 'processed_image_path', 'error_message', 'updated_at', 'notified_at']);

        // Contar pendientes / en proceso (para el badge del campana)
        $pendingCount = VirtualFitting::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])
            ->count();

        return response()->json([
            'notifications' => $news->map(fn ($f) => [
                'id'         => $f->id,
                'status'     => $f->status,
                'product'    => $f->product?->name ?? 'Producto',
                'slug'       => $f->product?->slug,
                'image'      => $f->processed_image_path
                                    ? asset('storage/' . $f->processed_image_path)
                                    : null,
                'error'      => $f->error_message,
                'time'       => $f->updated_at->diffForHumans(),
            ]),
            'pending_count' => $pendingCount,
        ]);
    }

    /**
     * POST /fitting/mark-read — Marca las notificaciones como vistas.
     */
    public function markRead(): JsonResponse
    {
        VirtualFitting::where('user_id', Auth::id())
            ->whereNull('notified_at')
            ->update(['notified_at' => now()]);

        return response()->json(['ok' => true]);
    }

    /**
     * POST /fitting/{fitting}/retry — Reintenta un fitting fallido.
     */
    public function retry(VirtualFitting $fitting): RedirectResponse
    {
        // Verificar pertenencia
        abort_unless($fitting->user_id === Auth::id(), 403);
        abort_unless($fitting->isFailed() || $fitting->isPending(), 422, 'Solo puedes reintentar pruebas fallidas.');

        $fitting->update([
            'status'        => VirtualFitting::STATUS_PENDING,
            'error_message' => null,
            'notified_at'   => null,
        ]);

        ProcessVirtualFittingJob::dispatch($fitting->id);

        Log::info('[FittingStatus] Reintento manual disparado.', [
            'fitting_id' => $fitting->id,
            'user_id'    => Auth::id(),
        ]);

        return back()->with('success', '✅ Reintentando tu prueba virtual. Te avisaremos cuando esté lista.');
    }
}
