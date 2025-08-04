@extends('layouts.app')

@section('title', 'Crear Categoría')

@section('content')
    <div class="container max-w-3xl mx-auto">
        <h1 class="mb-4 text-2xl font-bold leading-none text-gray-700">Crear Categoría</h1>
        <form action="{{ route('categorias.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="flex flex-col">
                <label for="nombre" class="mb-2 font-medium text-gray-700">Nombre de la Categoría</label>
                <input type="text" name="nombre" id="nombre"
                    class="form-input @error('nombre') border-red-500 @enderror"
                    placeholder="Ingrese el nombre de la categoría" required>
                @error('nombre')
                    <div class="text-sm text-red-500">{{ $message }}</div>
                @enderror
                <label for="descripcion" class="mt-4 mb-2 font-medium text-gray-700">Descripción de la Categoría</label>
                <textarea type="text" name="descripcion" id="descripcion"
                    class="form-input h-32 resize-none @error('descripcion') border-red-500 @enderror"
                    placeholder="Ingrese el descripcion de la categoría"></textarea>
                @error('descripcion')
                    <div class="text-sm text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex justify-between">
                <a href="{{ route('categorias.index') }}"
                    class="px-4 py-2 font-medium text-white transition duration-200 bg-gray-800 rounded-lg cursor-pointer hover:bg-gray-700">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-4 py-2 font-medium text-white transition duration-200 bg-green-800 rounded-lg cursor-pointer hover:bg-green-700">
                    Guardar Categoría
                </button>
            </div>
        </form>
    </div>
@endsection
