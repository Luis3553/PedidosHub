<div>
    <div class="flex items-center justify-between w-full p-4 mb-4 bg-white shadow-sm rounded-2xl">
        <div class="relative w-full max-w-48">
            <input type="text" wire:model.debounce.500ms.live="search" name="search" class="form-input"
                placeholder="Buscar pedidos...">
            <i class="absolute text-xl -translate-y-1/2 mgc_search_line top-1/2 right-3"></i>
        </div>
    </div>

    @if ($pedidos->isNotEmpty())
        <div class="p-4 mt-4 bg-white shadow-sm rounded-2xl">
            <table class="table-style">
                <thead class="thead-style">
                    <tr class="bg-gray-200">
                        <th class="th-style">ID</th>
                        <th class="th-style">Cantidad</th>
                        <th class="th-style">Total</th>
                        <th class="th-style">Fecha</th>
                        <th class="th-style">Estado</th>
                        <th class="th-style">Usuario</th>
                        <th class="th-style">Método de Pago</th>
                        <th class="w-16 th-style">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pedidos as $pedido)
                        <tr class="tr-style">
                            <td class="td-style">{{ $pedido->id }}</td>
                            <td class="td-style">{{ $pedido->cantidad }}</td>
                            <td class="td-style">${{ number_format($pedido->total, 2) }}</td>
                            <td class="td-style">{{ $pedido->fecha }}</td>
                            <td class="td-style">
                                <span
                                    class="px-2 py-1 text-xs font-bold text-white rounded-lg 
                    {{ $pedido->estado == 'facturado' ? 'bg-green-500' : ($pedido->estado == 'cancelado' ? 'bg-red-500' : 'bg-gray-500') }}">
                                    {{ ucfirst($pedido->estado) }}
                                </span>
                            </td>
                            <td class="td-style">{{ $pedido->usuario->nombre ?? 'N/A' }}</td>
                            <td class="td-style">{{ $pedido->metodoPago->nombre ?? 'N/A' }}</td>
                            <td class="td-style">
                                <div class="flex items-center justify-end gap-4">
                                    <a href="{{ route('pedidos.show', $pedido->id) }}"
                                        class="px-2 py-1 text-white bg-gray-800 rounded cursor-pointer hover:bg-gray-900">
                                        <i class="mgc_eye_2_fill"></i>
                                    </a>
                                    @if ($pedido->estado !== 'cancelado' && $pedido->estado !== 'facturado')
                                        @role('admin')
                                            <form action="{{ route('pedidos.makeInvoice', $pedido->id) }}" method="POST">
                                                @csrf @method('POST')
                                                <button
                                                    class="px-2 py-1 text-white bg-green-800 rounded cursor-pointer hover:bg-green-900">
                                                    Facturar
                                                </button>
                                            </form>
                                        @endrole
                                        <form action="{{ route('pedidos.cancel', $pedido) }}" method="POST"
                                            class="inline-block">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="px-2 py-1 text-white bg-red-500 rounded cursor-pointer hover:bg-red-600">
                                                Cancelar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
            <div class="mt-4">
                <input type="hidden" wire:model="page">
                {{ $pedidos->links('pagination::tailwind') }}
            </div>
        </div>
    @else
        <span class="ms-2">No hay pedidos</span>
    @endif
</div>
