@extends('layouts.app')

@section('content')
    <div class="max-w-5xl px-4 py-6 mx-auto bg-white shadow-sm rounded-2xl">

        <h2 class="mb-4 text-2xl font-bold text-gray-800">Detalles del Pedido #{{ $pedido->id }}</h2>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="p-4 bg-gray-50 rounded-xl">
                <h3 class="mb-2 text-lg font-semibold text-gray-700">Información del Pedido</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li><strong>Fecha:</strong> {{ $pedido->fecha }}</li>
                    <li><strong>Cantidad total:</strong> {{ $pedido->cantidad }}</li>
                    <li><strong>Total:</strong> ${{ number_format($pedido->total, 2) }}</li>
                    <li>
                        <strong>Estado:</strong>
                        @php
                            $estadoColor = match ($pedido->estado) {
                                'facturado' => 'bg-green-500',
                                'cancelado' => 'bg-red-500',
                                default => 'bg-gray-500',
                            };
                        @endphp
                        <span class="px-2 py-1 text-xs font-bold text-white rounded {{ $estadoColor }}">
                            {{ ucfirst($pedido->estado) }}
                        </span>
                    </li>
                </ul>
            </div>

            <div class="p-4 bg-gray-50 rounded-xl">
                <h3 class="mb-2 text-lg font-semibold text-gray-700">Información del Cliente</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li><strong>Nombre:</strong> {{ $pedido->usuario->nombre ?? 'N/A' }}</li>
                    <li><strong>Email:</strong> {{ $pedido->usuario->email ?? 'N/A' }}</li>
                    <li><strong>Método de Pago:</strong> {{ $pedido->metodoPago->nombre ?? 'N/A' }}</li>
                </ul>
            </div>
        </div>

        <div class="mt-8">
            <h3 class="mb-4 text-lg font-semibold text-gray-700">Productos del Pedido</h3>

            @if ($pedido->detalles->isNotEmpty())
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
                            @foreach ($pedido->detalles as $detalle)
                                <tr>
                                    <td class="px-4 py-2">{{ $detalle->producto->nombre ?? 'N/A' }}</td>
                                    <td class="px-4 py-2">{{ $detalle->cantidad }}</td>
                                    <td class="px-4 py-2">${{ number_format($detalle->precio_unitario, 2) }}</td>
                                    <td class="px-4 py-2">
                                        ${{ number_format($detalle->cantidad * $detalle->precio_unitario, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-gray-500">Este pedido no tiene productos asociados.</p>
            @endif
        </div>

        <div class="mt-8">
            <a href="{{ route('pedidos.index') }}"
                class="inline-block px-4 py-2 text-sm font-medium text-white bg-gray-700 rounded hover:bg-gray-800">
                Volver a la lista
            </a>
        </div>

    </div>
@endsection
