<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Services\Ecommerce\CategoryService;
use App\Services\Ecommerce\ProductService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly CategoryService $categoryService,
    ) {}

    public function index(Request $request): View|string
    {
        $filters = array_filter([
            'search'      => $request->string('search')->toString(),
            'category_id' => $request->integer('category_id') ?: null,
            'gender'      => $request->string('gender')->toString(),
            'min_price'   => $request->float('min_price') ?: null,
            'max_price'   => $request->float('max_price') ?: null,
        ]);

        // ── Patrón Controlador Dual ───────────────────────────────────────────
        if ($request->ajax()) {
            $products = $this->productService->getAvailableProducts($filters, 12);
            return view('products.partials.grid', compact('products'))->render();
        }

        // Vista esqueleto: carga instantánea, el JS hace el fetch
        $categories = $this->categoryService->getParentCategories();
        $banners = Banner::where('is_active', true)
            ->orderBy('position')
            ->take(3)
            ->get();

        return view('products.index', compact('filters', 'categories', 'banners'));
    }

    public function show(string $slug): View|RedirectResponse
    {
        $product = $this->productService->getProductBySlug($slug);

        if (!$product->is_active) {
            return redirect()->route('products.index')->with('warning', 'Ese producto no está disponible.');
        }

        return view('products.show', compact('product'));
    }
}
