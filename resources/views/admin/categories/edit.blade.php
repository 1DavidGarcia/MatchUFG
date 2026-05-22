@extends('layouts.admin')

@section('title', 'Editar Categoría')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold">Editar: {{ $category->name }}</h1>
</div>

<div class="max-w-2xl bg-slate-800 border border-slate-700 shadow-xl rounded-xl p-8">
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')
        <div>
            <label class="block text-slate-300 font-medium mb-2">Nombre de la Categoría</label>
            <input type="text" name="name" 
                   class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all"
                   required value="{{ old('name', $category->name) }}">
            @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-slate-300 font-medium mb-2">Categoría Padre</label>
            <select name="parent_id" 
                    class="w-full bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                <option value="" class="bg-slate-900">Ninguna (Es principal)</option>
                @foreach($parents as $parent)
                    @if($parent->id !== $category->id)
                        <option value="{{ $parent->id }}" class="bg-slate-900" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-3 bg-slate-900/50 p-4 rounded-lg border border-slate-700/50">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} 
                   class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-slate-800">
            <label for="is_active" class="text-slate-300 font-medium cursor-pointer">Categoría Activa</label>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-slate-700">
            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-8 rounded-lg transition-colors shadow-lg shadow-indigo-500/20">
                Actualizar Categoría
            </button>
            <a href="{{ route('admin.categories.index') }}" 
               class="text-slate-400 hover:text-white font-medium transition-colors">
                Cancelar
            </a>
        </div>
    </form>
</div>

@endsection
