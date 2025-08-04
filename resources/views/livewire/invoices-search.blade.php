<div>
    <div class="flex items-center justify-between w-full p-4 mb-4 bg-white shadow-sm rounded-2xl">
        <div class="relative w-full max-w-48">
            <input type="text" wire:model.debounce.500ms.live="search" name="search" class="form-input"
                placeholder="Buscar facturas...">
            <i class="absolute text-xl -translate-y-1/2 mgc_search_line top-1/2 right-3"></i>
        </div>
    </div>

    @if ($facturas->isNotEmpty())
        <div class="p-4 mt-4 bg-white shadow-sm rounded-2xl">
            <table class="w-full text-sm text-left table-auto">
                <thead class="text-gray-700 bg-gray-100">
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Cliente</th>
                        <th class="px-4 py-2">Total</th>
                        <th class="px-4 py-2">Fecha de Emisión</th>
                        <th class="px-4 py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($facturas as $factura)
                        <tr>
                            <td class="px-4 py-2">{{ $factura->id }}</td>
                            <td class="px-4 py-2">{{ $factura->usuario->nombre ?? 'N/A' }}</td>
                            <td class="px-4 py-2">${{ number_format($factura->total, 2) }}</td>
                            <td class="px-4 py-2">{{ $factura->fecha }}</td>
                            <td class="px-4 py-2">
                                <a href="{{ route('facturas.show', $factura->id) }}"
                                    class="px-2 py-1 text-white bg-gray-800 rounded cursor-pointer hover:bg-gray-900">
                                    <i class="mgc_eye_2_fill"></i>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                <input type="hidden" wire:model="page">
                {{ $facturas->links('pagination::tailwind') }}
            </div>
        </div>
    @else
        <span class="ms-2 text-gray-600">No hay facturas</span>
    @endif
</div>
