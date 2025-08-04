@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
    <div class="container max-w-3xl mx-auto">
        <h1 class="mb-4 text-2xl font-bold leading-none text-gray-700">Editar Producto</h1>
        <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <!-- Nombre -->
                <div class="flex flex-col">
                    <label for="nombre" class="mb-2 font-medium text-gray-700">Nombre del Producto</label>
                    <input type="text" name="nombre" id="nombre"
                        class="form-input @error('nombre') border-red-500 @enderror"
                        value="{{ old('nombre', $producto->nombre) }}" required>
                    @error('nombre')
                        <div class="text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Precio -->
                <div class="flex flex-col">
                    <label for="precio" class="mb-2 font-medium text-gray-700">Precio</label>
                    <input type="number" name="precio" id="precio"
                        class="form-input @error('precio') border-red-500 @enderror"
                        value="{{ old('precio', $producto->precio) }}" step="0.01" required>
                    @error('precio')
                        <div class="text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Cantidad -->
                <div class="flex flex-col">
                    <label for="cantidad" class="mb-2 font-medium text-gray-700">Cantidad</label>
                    <input type="number" name="cantidad" id="cantidad"
                        class="form-input @error('cantidad') border-red-500 @enderror"
                        value="{{ old('cantidad', $producto->cantidad) }}" required>
                    @error('cantidad')
                        <div class="text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Categoría -->
                <div class="flex flex-col">
                    <label for="categoria_id" class="mb-2 font-medium text-gray-700">Categoría</label>
                    <select name="categoria_id" id="categoria_id"
                        class="form-input @error('categoria_id') border-red-500 @enderror" required>
                        <option value="">Seleccione una categoría</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}"
                                {{ $producto->categoria_id == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('categoria_id')
                        <div class="text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Imagen -->
                <div class="flex flex-col col-span-2">
                    <label for="imagen" class="mb-2 font-medium text-gray-700">Imagen</label>
                    <input type="file" name="imagen" id="imagen"
                        class="form-input @error('imagen') border-red-500 @enderror" accept="image/*">
                    @error('imagen')
                        <div class="text-sm text-red-500">{{ $message }}</div>
                    @enderror
                    <!-- Mostrar imagen actual -->
                    @if ($producto->imagen)
                        <div class="mt-2">
                            <p class="text-gray-700">Imagen actual:</p>
                            <img src="data:image/png;base64,{{ $producto->imagen }}" alt="Imagen del producto"
                                class="object-cover w-20 h-20 rounded">
                        </div>
                    @endif
                </div>

                <!-- Descripción -->
                <div class="flex flex-col md:col-span-2">
                    <label for="descripcion" class="mb-2 font-medium text-gray-700">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="3"
                        class="form-input resize-none @error('descripcion') border-red-500 @enderror">{{ old('descripcion', $producto->descripcion) }}</textarea>
                    @error('descripcion')
                        <div class="text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('productos.index') }}"
                    class="px-4 py-2 font-medium text-white transition duration-200 bg-gray-800 rounded-lg cursor-pointer hover:bg-gray-700">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-4 py-2 font-medium text-white transition duration-200 bg-green-800 rounded-lg cursor-pointer hover:bg-green-700">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
@endsection
