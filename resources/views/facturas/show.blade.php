@extends('layouts.app')

@section('content')
    <div class="max-w-5xl px-4 py-6 mx-auto bg-white shadow-sm rounded-2xl">

        <h2 class="mb-4 text-2xl font-bold text-gray-800">Detalles de la Factura #{{ $factura->id }}</h2>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="p-4 bg-gray-50 rounded-xl">
                <h3 class="mb-2 text-lg font-semibold text-gray-700">Información de la Factura</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li><strong>Fecha de Emisión:</strong> {{ $factura->fecha_emision }}</li>
                    <li><strong>Total:</strong> ${{ number_format($factura->total, 2) }}</li>
                    <li><strong>ID del Pedido:</strong> {{ $factura->pedido_id }}</li>
                </ul>
            </div>

            <div class="p-4 bg-gray-50 rounded-xl">
                <h3 class="mb-2 text-lg font-semibold text-gray-700">Información del Cliente</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li><strong>Nombre:</strong> {{ $factura->usuario->nombre ?? 'N/A' }}</li>
                    <li><strong>Email:</strong> {{ $factura->usuario->email ?? 'N/A' }}</li>
                    <li><strong>Método de Pago:</strong> {{ $factura->metodoPago->nombre ?? 'N/A' }}</li>
                </ul>
            </div>
        </div>

        @if ($factura->pedido && $factura->pedido->detalles->isNotEmpty())
            <div class="mt-8">
                <h3 class="mb-4 text-lg font-semibold text-gray-700">Productos Asociados</h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left table-auto">
                        <thead class="text-gray-700 bg-gray-100">
                            <tr>
                                <th class="px-4 py-2">Producto</th>
                                <th class="px-4 py-2">Cantidad</th>
                                <th class="px-4 py-2">Precio Unitario</th>
                                <th class="px-4 py-2">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($factura->pedido->detalles as $detalle)
                                <tr>
                                    <td class="px-4 py-2">{{ $detalle->producto->nombre ?? 'N/A' }}</td>
                                    <td class="px-4 py-2">{{ $detalle->cantidad }}</td>
                                    <td class="px-4 py-2">${{ number_format($detalle->precio_unitario, 2) }}</td>
                                    <td class="px-4 py-2">
                                        ${{ number_format($detalle->cantidad * $detalle->precio_unitario, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="mt-8">
            <a href="{{ route('facturas.index') }}"
                class="inline-block px-4 py-2 text-sm font-medium text-white bg-gray-700 rounded hover:bg-gray-800">
                Volver a la lista
            </a>
        </div>

    </div>
@endsection
