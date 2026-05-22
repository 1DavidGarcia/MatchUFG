<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Jobs\ProcessVirtualFittingJob;
use App\Models\VirtualFitting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * VirtualFittingController
 *
 * Recibe la foto del usuario, la persiste en storage,
 * crea el registro en virtual_fittings con estado 'pending'
 * y despacha el Job asíncrono ProcessVirtualFittingJob.
 */
final class VirtualFittingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // ── 1. Validación ─────────────────────────────────────────────────────
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'user_photo' => [
                'required',
                'file',
                'image',
                // Validación real de tipo MIME (no solo extensión)
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:10240', // 10 MB
            ],
        ], [
            'user_photo.required'  => 'Debes subir una foto tuya.',
            'user_photo.image'     => 'El archivo debe ser una imagen.',
            'user_photo.mimetypes' => 'Solo se aceptan imágenes JPG, PNG o WEBP.',
            'user_photo.max'       => 'La foto no debe superar 10 MB.',
            'product_id.exists'    => 'El producto seleccionado no existe.',
        ]);

        try {
            // ── 2. Guardar la foto del usuario en storage ─────────────────────
            // Ruta: storage/app/public/fittings/users/{user_id}/{timestamp}.ext
            $path = $request->file('user_photo')->store(
                'fittings/users/' . Auth::id(),
                'public'
            );

            if (!$path) {
                throw new \RuntimeException('No se pudo guardar la imagen en el servidor.');
            }

            // ── 3. Crear el registro en BD con estado 'pending' ───────────────
            $fitting = VirtualFitting::create([
                'user_id'             => Auth::id(),
                'product_id'          => $validated['product_id'],
                'original_image_path' => $path,
                'status'              => VirtualFitting::STATUS_PENDING,
            ]);

            // ── 4. Despachar el Job a la cola 'ai-processing' ─────────────────
            ProcessVirtualFittingJob::dispatch($fitting->id);

            Log::info('[VirtualFitting] Fitting creado y Job despachado.', [
                'fitting_id' => $fitting->id,
                'user_id'    => Auth::id(),
                'product_id' => $validated['product_id'],
            ]);

            // ── 5. Redirigir al producto con mensaje de éxito ─────────────────
            return back()->with('fitting_queued', true);

        } catch (\Throwable $e) {
            Log::error('[VirtualFitting] Error al crear el fitting.', [
                'user_id'    => Auth::id(),
                'product_id' => $validated['product_id'] ?? null,
                'error'      => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Ocurrió un error al procesar tu solicitud. Inténtalo de nuevo.')
                ->withInput();
        }
    }
}
