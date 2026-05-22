<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\VirtualFitting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

final class AccountController extends Controller
{
    /**
     * GET /mi-cuenta/probador
     * Muestra el historial de pruebas virtuales del usuario autenticado.
     * Eager loading de 'product' para evitar N+1.
     */
    public function fittings(): View
    {
        $fittings = VirtualFitting::with([
                'product:id,name,slug,price,main_image_path',
            ])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(9);

        return view('account.fittings', compact('fittings'));
    }
}
