<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()
            ->orderBy('position')
            ->orderByDesc('is_active')
            ->latest()
            ->paginate(10);

        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banners.create_edit', [
            'banner' => new Banner(),
            'products' => Product::all(),
        ]);
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['image_path'] = $request->file('image')->store('banners', 'public');

        DB::transaction(function () use ($data) {
            if ($data['is_active']) {
                Banner::where('position', $data['position'])
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            Banner::create($data);
        });

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner creado correctamente.');
    }

    public function edit(Banner $banner): View
    {
        $products = Product::all();
        return view('admin.banners.create_edit', compact('banner', 'products'));
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($banner->image_path);
            $data['image_path'] = $request->file('image')->store('banners', 'public');
        }

        DB::transaction(function () use ($banner, $data) {
            if ($data['is_active']) {
                Banner::where('position', $data['position'])
                    ->where('is_active', true)
                    ->whereKeyNot($banner->id)
                    ->update(['is_active' => false]);
            }

            $banner->update($data);
        });

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner actualizado correctamente.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        Storage::disk('public')->delete($banner->image_path);
        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner eliminado correctamente.');
    }

    public function toggle(Banner $banner): RedirectResponse
    {
        DB::transaction(function () use ($banner) {
            if (! $banner->is_active) {
                Banner::where('position', $banner->position)
                    ->where('is_active', true)
                    ->whereKeyNot($banner->id)
                    ->update(['is_active' => false]);
            }

            $banner->update([
                'is_active' => ! $banner->is_active,
            ]);
        });

        return back()->with('success', 'Estado del banner actualizado.');
    }
}
