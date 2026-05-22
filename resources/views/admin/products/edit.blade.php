@extends('layouts.admin')

@section('title', 'Editar Producto')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold">Editar: {{ $product->name }}</h1>
</div>

<div class="bg-slate-800 border border-slate-700 shadow-xl rounded-xl p-8">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div>
                    <label class="block text-slate-300 font-medium mb-2">Nombre del Producto</label>
                    <input type="text" name="name" 
                           class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                           required value="{{ old('name', $product->name) }}">
                    @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-400 font-medium mb-2 flex items-center gap-2">
                            <span>SKU</span>
                            <span class="text-[10px] bg-slate-700 px-2 py-0.5 rounded text-slate-300 uppercase">Fijo</span>
                        </label>
                        <input type="text" name="sku" 
                               class="w-full bg-slate-800/50 border-slate-700 text-slate-500 rounded-lg px-4 py-2.5 cursor-not-allowed outline-none"
                               readonly value="{{ old('sku', $product->sku) }}">
                        @error('sku') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-slate-300 font-medium mb-2">Categoría</label>
                        <select name="category_id" 
                                class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none" 
                                required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" class="bg-slate-900" {{ $product->category_id === $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-slate-300 font-medium mb-2">Precio ($)</label>
                        <input type="number" step="0.01" name="price" 
                               class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                               required value="{{ old('price', $product->price) }}">
                    </div>
                    <div>
                        <label class="block text-slate-300 font-medium mb-2">Descuento (%)</label>
                        <input type="number" name="discount_percentage" min="0" max="100"
                               class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                               value="{{ old('discount_percentage', $product->discount_percentage) }}">
                    </div>
                    <div>
                        <label class="block text-slate-300 font-medium mb-2">Stock Disponible</label>
                        <input type="number" name="stock" 
                               class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                               required value="{{ old('stock', $product->stock) }}">
                    </div>
                </div>

            </div>

            <div class="space-y-6">
                <div>
                    <label class="block text-slate-300 font-medium mb-2">Imagen del Producto</label>
                    <div class="flex items-start gap-4">
                        @if($product->main_image_path)
                            <div class="relative shrink-0">
                                <img src="{{ Storage::url($product->main_image_path) }}" 
                                     class="w-24 h-24 object-cover rounded-lg border border-slate-700 shadow-lg">
                                <span class="absolute -top-2 -right-2 bg-indigo-500 text-white text-[10px] px-1.5 py-0.5 rounded-full font-bold">ACTUAL</span>
                            </div>
                        @endif
                        <div class="relative flex-1 group border-2 border-dashed border-slate-700 rounded-xl p-4 transition-all hover:border-indigo-500/50 bg-slate-900/30">
                            <input type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                            <div class="text-center py-2">
                                <span class="text-2xl block mb-1 opacity-50 group-hover:opacity-100 transition-opacity">🔄</span>
                                <p class="text-xs text-slate-400">Cambiar imagen</p>
                            </div>
                        </div>
                    </div>
                    @error('image') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Galería de Imágenes --}}
                <div class="border-t border-slate-700 pt-6">
                    <label class="block text-slate-300 font-medium mb-4">Galería de Imágenes</label>
                    
                    <div class="grid grid-cols-4 gap-4 mb-6">
                        @foreach($product->images as $img)
                            <div class="relative group aspect-square rounded-lg overflow-hidden border border-slate-700 bg-slate-900">
                                <img src="{{ Storage::url($img->image_path) }}" class="w-full h-full object-cover">
                                <button type="button" 
                                        onclick="confirmImageDeletion('{{ route('admin.products.images.destroy', [$product->id, $img->id]) }}')"
                                        class="absolute inset-0 bg-red-500/80 text-white opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center font-bold text-xs uppercase">
                                    Eliminar
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <div class="relative group border-2 border-dashed border-slate-700 rounded-xl p-4 transition-all hover:border-indigo-500/50 bg-slate-900/30">
                        <input type="file" name="gallery[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                        <div class="text-center py-4">
                            <span class="text-2xl block mb-1 opacity-50 group-hover:opacity-100 transition-opacity">📸</span>
                            <p class="text-xs text-slate-400">Añadir más fotos a la galería</p>
                        </div>
                    </div>
                </div>


                <div>
                    <label class="block text-slate-300 font-medium mb-2">Descripción</label>
                    <textarea name="description" rows="4" 
                              class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                              placeholder="Describe las características principales del producto...">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="flex gap-8 p-4 bg-slate-900/50 rounded-lg border border-slate-700/50">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} 
                               class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-slate-800">
                        <span class="text-slate-300 font-medium group-hover:text-white transition-colors">Activo</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} 
                               class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-slate-800">
                        <span class="text-slate-300 font-medium group-hover:text-white transition-colors">Destacado</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 mt-10 pt-6 border-t border-slate-700">
            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-10 rounded-lg transition-all shadow-lg shadow-indigo-500/20 active:scale-95">
                Actualizar Producto
            </button>
            <a href="{{ route('admin.products.index') }}" 
               class="text-slate-400 hover:text-white font-medium transition-colors">
                Cancelar
            </a>
        </div>
    </form>
</div>

@endsection

<form id="delete-image-form" method="POST" style="display:none;">
    @csrf @method('DELETE')
</form>

@push('scripts')
<script>
    function confirmImageDeletion(url) {
        if (confirm('¿Estás seguro de que deseas eliminar esta imagen de la galería?')) {
            const form = document.getElementById('delete-image-form');
            form.action = url;
            form.submit();
        }
    }
</script>
@endpush

