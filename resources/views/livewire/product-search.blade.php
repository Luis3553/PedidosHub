<div>
    <div class="flex items-center justify-between w-full p-4 mb-4 bg-white shadow-sm rounded-2xl">
        <div class="relative w-full max-w-48">
            <input type="text" wire:model.debounce.500ms.live="search" name="search" class="form-input"
                placeholder="Buscar productos...">
            <i class="absolute text-xl -translate-y-1/2 mgc_search_line top-1/2 right-3"></i>
        </div>
        <a href="{{ route('productos.create') }}"
            class="flex items-center justify-center gap-2 px-3 py-2 text-white bg-green-800 rounded hover:bg-green-700 h-fit">
            <i class="text-2xl mgc_add_circle_line"></i>Añadir
        </a>
    </div>

    @if ($productos->isNotEmpty())
        <div class="p-4 mt-4 bg-white shadow-sm rounded-2xl">
            <table class="table-style">
                <thead class="thead-style">
                    <tr class="bg-gray-200">
                        <th class="th-style">Código</th>
                        <th class="th-style">Imagen</th>
                        <th class="th-style">Nombre</th>
                        <th class="th-style">Precio</th>
                        <th class="th-style">Cantidad</th>
                        <th class="th-style">Categoría</th>
                        <th class="w-16 th-style">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($productos as $producto)
                        <tr class="tr-style">
                            <td class="td-style">{{ $producto->id }}</td>
                            <td class="td-style">
                                <div class="bg-gray-400 size-18">
                                    @if ($producto->imagen)
                                        <img src="data:image/png;base64,{{ $producto->imagen }}" alt="producto-imagen">
                                    @else
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/1/14/Product_sample_icon_picture.png"
                                            alt="producto-imagen">
                                    @endif
                                </div>
                            </td>
                            <td class="td-style">{{ $producto->nombre }}</td>
                            <td class="td-style">{{ $producto->precio }}</td>
                            <td class="td-style">{{ $producto->cantidad }}</td>
                            <td class="td-style">{{ $producto->categoria->nombre }}</td>
                            <td class="td-style">
                                <div class="flex items-center justify-end gap-4">
                                    <a href="{{ route('productos.edit', $producto->id) }}"
                                        class="px-2 py-1 text-white bg-blue-500 rounded cursor-pointer hover:bg-blue-600">Editar</a>
                                    <form action="{{ route('productos.destroy', $producto) }}" method="POST"
                                        class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="px-2 py-1 text-white bg-red-500 rounded cursor-pointer hover:bg-red-600">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
                <input type="hidden" wire:model="page">
                {{ $productos->links('pagination::tailwind') }}
            </div>
        </div>
    @else
        <span class="ms-2">No hay Productos</span>
    @endif
</div>
