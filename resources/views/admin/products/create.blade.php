@extends('layouts.admin')

@section('title', 'Crear Producto')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold">Crear Producto</h1>
</div>

<div class="bg-slate-800 border border-slate-700 shadow-xl rounded-xl p-8">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div>
                    <label class="block text-slate-300 font-medium mb-2">Nombre del Producto</label>
                    <input type="text" name="name" id="product_name"
                           class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                           required value="{{ old('name') }}" placeholder="Ej: Camiseta Oversize Negra">
                    @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-400 font-medium mb-2 flex items-center gap-2">
                            <span>SKU</span>
                            <span class="text-[10px] bg-slate-700 px-2 py-0.5 rounded text-slate-300 uppercase">Automático</span>
                        </label>
                        <input type="text" name="sku" id="product_sku"
                               class="w-full bg-slate-800/50 border-slate-700 text-slate-500 rounded-lg px-4 py-2.5 cursor-not-allowed outline-none"
                               readonly value="{{ old('sku') }}" placeholder="MTCH-XXXX-XXXX">
                        @error('sku') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-slate-300 font-medium mb-2">Categoría</label>
                        <select name="category_id" 
                                class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none" 
                                required>
                            <option value="" class="bg-slate-900">Seleccionar...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" class="bg-slate-900">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-slate-300 font-medium mb-2">Precio ($)</label>
                        <input type="number" step="0.01" name="price" 
                               class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                               required value="{{ old('price') }}" placeholder="0.00">
                    </div>
                    <div>
                        <label class="block text-slate-300 font-medium mb-2">Descuento (%)</label>
                        <input type="number" name="discount_percentage" min="0" max="100"
                               class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                               value="{{ old('discount_percentage', 0) }}">
                    </div>
                    <div>
                        <label class="block text-slate-300 font-medium mb-2">Stock Inicial</label>
                        <input type="number" name="stock" 
                               class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                               required value="{{ old('stock', 0) }}">
                    </div>
                </div>

            </div>

            <div class="space-y-6">
                <div>
                    <label class="block text-slate-300 font-medium mb-2">Imagen Principal</label>
                    <div class="relative group border-2 border-dashed border-slate-700 rounded-xl p-4 transition-all hover:border-indigo-500/50 bg-slate-900/30">
                        <input type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                        <div class="text-center py-4">
                            <span class="text-3xl block mb-2 opacity-50 group-hover:opacity-100 transition-opacity">🖼️</span>
                            <p class="text-sm text-slate-400">Subir imagen del producto</p>
                            <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-wider">JPG, PNG, WEBP (MÁX. 2MB)</p>
                        </div>
                    </div>
                    @error('image') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-slate-300 font-medium mb-2">Galería de Imágenes</label>
                    <div class="relative group border-2 border-dashed border-slate-700 rounded-xl p-4 transition-all hover:border-indigo-500/50 bg-slate-900/30">
                        <input type="file" name="gallery[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                        <div class="text-center py-4">
                            <span class="text-3xl block mb-2 opacity-50 group-hover:opacity-100 transition-opacity">📸</span>
                            <p class="text-sm text-slate-400">Subir múltiples fotos (opcional)</p>
                            <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-wider">Puedes seleccionar varios archivos</p>
                        </div>
                    </div>
                </div>


                <div>
                    <label class="block text-slate-300 font-medium mb-2">Descripción</label>
                    <textarea name="description" rows="4" 
                              class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                              placeholder="Describe las características principales del producto...">{{ old('description') }}</textarea>
                </div>

                <div class="flex gap-8 p-4 bg-slate-900/50 rounded-lg border border-slate-700/50">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="checkbox" name="is_active" value="1" checked 
                               class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-slate-800">
                        <span class="text-slate-300 font-medium group-hover:text-white transition-colors">Activo</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="checkbox" name="is_featured" value="1" 
                               class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-slate-800">
                        <span class="text-slate-300 font-medium group-hover:text-white transition-colors">Destacado</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 mt-10 pt-6 border-t border-slate-700">
            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-10 rounded-lg transition-all shadow-lg shadow-indigo-500/20 active:scale-95">
                Guardar Producto
            </button>
            <a href="{{ route('admin.products.index') }}" 
               class="text-slate-400 hover:text-white font-medium transition-colors">
                Cancelar
            </a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
    const nameInput = document.getElementById('product_name');
    const catInput = document.querySelector('select[name="category_id"]');
    const skuInput = document.getElementById('product_sku');

    function updateSkuPreview() {
        const name = nameInput.value;
        const catId = catInput.value || 'X';
        
        if (name.length > 2) {
            const slug = name.toLowerCase()
                .normalize("NFD").replace(/[\u0300-\u036f]/g, "")
                .replace(/[^a-z0-9]/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '')
                .substring(0, 8)
                .toUpperCase();
            
            skuInput.value = `MTCH-${catId}-${slug}-XXXX`;
        } else {
            skuInput.value = '';
        }
    }

    nameInput.addEventListener('input', updateSkuPreview);
    catInput.addEventListener('change', updateSkuPreview);
</script>
@endpush


