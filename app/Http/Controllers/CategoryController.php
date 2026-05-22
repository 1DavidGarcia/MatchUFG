<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Services\Ecommerce\CategoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class CategoryController extends Controller
{
    public function __construct(private readonly CategoryService $service) {}

    public function index(Request $request): View|string
    {
        if ($request->ajax()) {
            $categories = $this->service->getAllCategories()->toQuery()->paginate(15);
            return view('admin.categories.partials.table_rows', compact('categories'))->render();
        }
        return view('admin.categories.index');
    }

    public function create(): View
    {
        $parents = $this->service->getParentCategories();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        try {
            $this->service->createCategory($request->validated());
            return redirect()->route('admin.categories.index')->with('success', 'Categoría creada.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(int $id): View
    {
        $category = $this->service->getCategoryById($id);
        $parents  = $this->service->getParentCategories();
        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(CategoryRequest $request, int $id): RedirectResponse
    {
        try {
            $this->service->updateCategory($id, $request->validated());
            return redirect()->route('admin.categories.index')->with('success', 'Categoría actualizada.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->service->deleteCategory($id);
            return redirect()->route('admin.categories.index')->with('success', 'Categoría eliminada.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
