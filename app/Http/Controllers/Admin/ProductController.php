<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\AuditLog;

use App\Services\Ecommerce\CategoryService;
use App\Services\Ecommerce\ProductService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly CategoryService $categoryService
    ) {}

    public function index(Request $request): View|string
    {
        // ── Patrón Controlador Dual ───────────────────────────────────────────
        if ($request->ajax()) {
            $products = $this->productService->listProducts($request->all(), 15);
            return view('admin.products.partials.table_rows', compact('products'))->render();
        }

        return view('admin.products.index');
    }

    public function create(): View
    {
        $categories = $this->categoryService->getAllCategories();
        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        try {
            $product = $this->productService->createProduct(
                $request->validated(), 
                $request->file('image'),
                $request->file('gallery', [])
            );
            AuditLog::record('inventory', 'product_created', "Creó el producto \"{$product->name}\"", ['sku' => $product->sku]);

            return redirect()->route('admin.products.index')->with('success', 'Producto creado exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(int $id): View
    {
        $product    = $this->productService->getProductById($id);
        $categories = $this->categoryService->getAllCategories();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, int $id): RedirectResponse
    {
        try {
            $productOld = \App\Models\Product::findOrFail($id);
            $oldStock   = $productOld->stock;

            $product = $this->productService->updateProduct(
                $id, 
                $request->validated(), 
                $request->file('image'),
                $request->file('gallery', [])
            );

            // Log general
            AuditLog::record('inventory', 'product_updated', "Actualizó el producto \"{$product->name}\"", ['sku' => $product->sku]);


            // Log específico de stock si cambió (Auditoría Avanzada)
            if ($oldStock != $product->stock) {
                \App\Models\AuditLog::record(
                    'inventory',
                    'stock_updated',
                    "Ajuste manual de stock para \"{$product->name}\"",
                    [
                        'product_id' => $product->id,
                        'sku'        => $product->sku,
                        'old_stock'  => $oldStock,
                        'new_stock'  => $product->stock
                    ]
                );
            }


            return redirect()->route('admin.products.index')->with('success', 'Producto actualizado.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $product = $this->productService->getProductById($id);
            $name = $product->name;
            $sku  = $product->sku;
            $this->productService->deleteProduct($id);
            AuditLog::record('inventory', 'product_deleted', "Eliminó el producto \"{$name}\"", ['sku' => $sku]);

            return redirect()->route('admin.products.index')->with('success', 'Producto eliminado.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Elimina una imagen específica de la galería.
     */
    public function deleteImage(int $productId, int $imageId): RedirectResponse
    {
        try {
            $product = \App\Models\Product::findOrFail($productId);
            $image   = $product->images()->findOrFail($imageId);
            
            \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
            $image->delete();

            return back()->with('success', 'Imagen eliminada de la galería.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar imagen.');
        }
    }
}

