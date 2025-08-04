@extends('layouts.app')

@section('title', 'Carrito')

@section('content')
    <div class="container mx-auto">
        <h1 class="mb-4 text-2xl font-bold">Tu Carrito de Compras</h1>

        @if (session('cart') && count($cartItems) > 0)
            <div class="p-4 bg-white rounded-lg shadow-md">
                @foreach ($cartItems as $item)
                    <div class="flex items-center justify-between py-4 border-b">
                        <div class="flex items-center space-x-4">
                            @if ($item->producto->imagen)
                                <img src="data:image/png;base64,{{ $item->producto->imagen }}" alt="producto-imagen"
                                    class="object-cover w-16 h-16 rounded">
                            @else
                                <img class="object-cover w-16 h-16 rounded"
                                    src="https://upload.wikimedia.org/wikipedia/commons/1/14/Product_sample_icon_picture.png"
                                    alt="producto-imagen">
                            @endif
                            <div>
                                <h2 class="text-lg font-semibold">{{ $item->producto->nombre }}</h2>
                                <p class="text-gray-600">${{ number_format($item->producto->precio, 2) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-2">
                            <input type="number" min="1" max="{{ $item->producto->cantidad }}"
                                value="{{ $item->cantidad }}" class="w-16 p-1 text-center border rounded"
                                onchange="updateQuantity({{ $item->id }}, this.value)">

                            <button onclick="removeFromCart({{ $item->id }})"
                                class="text-red-500 cursor-pointer hover:text-red-700">
                                ❌
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-4 mt-6 bg-white rounded-lg shadow-md">
                <h2 class="text-xl font-bold">Total: ${{ number_format($total, 2) }}</h2>

                <form action="{{ route('checkout') }}" method="POST">
                    @csrf
                    <label class="block mt-4 mb-2">Selecciona Método de Pago:</label>
                    <select name="metodo_pago_id" class="w-full p-2 border rounded">
                        <option value="1">Tarjeta de crédito (Stripe)</option>
                        <option value="2">Efectivo</option>
                    </select>

                    <button type="submit"
                        class="w-full py-2 mt-4 text-white rounded-lg cursor-pointer bg-green-950 hover:bg-green-800">
                        Pagar Ahora
                    </button>
                </form>
            </div>
        @else
            <p class="text-gray-600">Tu carrito está vacío.</p>
        @endif
    </div>

    <script>
        let debounceTimer;

        function debounce(func, delay) {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(func, delay);
        }

        function updateQuantity(itemId, quantity) {
            debounce(() => {
                fetch(`/carrito/update/${itemId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        cantidad: quantity
                    })
                }).then(() => location.reload());
            }, 500);
        }

        function removeFromCart(itemId) {
            fetch(`/carrito/remove/${itemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(() => location.reload());
        }

        document.getElementById('metodo_pago').addEventListener('change', function() {
            let tarjetaInfo = document.getElementById('tarjeta-info');
            tarjetaInfo.style.display = this.value == "1" ? "grid" : "none";
        });
    </script>
@endsection
