<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * CartController — Carrito de compras basado en sesión.
 *
 * Estructura de sesión:
 *   cart => [
 *     product_id => [
 *       'id'       => int,
 *       'name'     => string,
 *       'price'    => float,
 *       'image'    => string|null,
 *       'slug'     => string,
 *       'quantity' => int,
 *     ],
 *     ...
 *   ]
 */
final class CartController extends Controller
{
    /** POST /carrito/agregar → Añadir producto al carrito (desde el modal o catálogo) */
    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity'   => ['sometimes', 'integer', 'min:1', 'max:10'],
        ]);

        $product  = Product::findOrFail($request->integer('product_id'));
        $quantity = $request->integer('quantity', 1);

        if ($product->stock <= 0) {
            return back()->with('error', 'Este producto no tiene stock disponible.');
        }

        // ── Actualizar sesión ─────────────────────────────────────────────────
        $cart = session()->get('cart', []);
        $id   = $product->id;

        if (isset($cart[$id])) {
            // Limitar a stock disponible
            $cart[$id]['quantity'] = min(
                $cart[$id]['quantity'] + $quantity,
                $product->stock
            );
        } else {
            $cart[$id] = [
                'id'       => $id,
                'name'     => $product->name,
                'price'    => (float) $product->price,
                'image'    => $product->main_image_path,
                'slug'     => $product->slug,
                'quantity' => min($quantity, $product->stock),
            ];
        }

        session()->put('cart', $cart);

        return back()->with(
            'cart_added',
            "✅ \"{$product->name}\" añadido al carrito."
        );
    }

    /** GET /carrito → Ver carrito */
    public function index(): \Illuminate\Contracts\View\View
    {
        $cart  = session()->get('cart', []);
        $total = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
        return view('cart.index', compact('cart', 'total'));
    }

    /** POST /carrito/eliminar/{id} → Quitar un ítem */
    public function remove(Request $request, int $productId): RedirectResponse
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    /** POST /carrito/vaciar → Vaciar todo */
    public function clear(): RedirectResponse
    {
        session()->forget('cart');
        return back()->with('success', 'Carrito vaciado.');
    }
}
