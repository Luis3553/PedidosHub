@extends('layouts.app')

@section('title', 'Comprar')

@section('content')
    <section>
        <div class="max-w-screen-xl mx-auto">
            <!-- Heading & Filters -->
            <div class="items-end justify-between mb-4 space-y-4 sm:flex sm:space-y-0 md:mb-4">
                <h1 class="text-2xl font-bold leading-none text-gray-700 ">Compra nuestros productos</h1>
            </div>
            @if ($productos->isNotEmpty())
                <div class="grid gap-4 mb-4 sm:grid-cols-2 md:mb-8 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($productos as $producto)
                        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                            <div class="w-full h-40">
                                @if ($producto->imagen)
                                    <img src="data:image/png;base64,{{ $producto->imagen }}" alt="producto-imagen"
                                        class="h-full mx-auto">
                                @else
                                    <img class="h-full mx-auto"
                                        src="https://upload.wikimedia.org/wikipedia/commons/1/14/Product_sample_icon_picture.png"
                                        alt="producto-imagen">
                                @endif
                            </div>
                            <div class="pt-6">
                                <span
                                    class="text-lg font-semibold leading-tight text-gray-900">{{ $producto->nombre }}</span>
                                <ul class="flex items-center gap-4 mt-2">
                                    <li class="flex items-center justify-between w-full gap-2">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M13 7h6l2 4m-8-4v8m0-8V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v9h2m8 0H9m4 0h2m4 0h2v-4m0 0h-5m3.5 5.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Zm-10 0a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z" />
                                            </svg>
                                            <p class="text-base font-medium text-gray-500">Stock: {{ $producto->cantidad }}
                                            </p>
                                        </div>
                                        <div class="relative flex items-center max-w-[8rem]">
                                            <button type="button" data-input-counter-decrement="quantity-input"
                                                class="h-8 px-3 bg-gray-100 border border-gray-300 cursor-pointer hover:bg-gray-200 rounded-s-lg focus:ring-gray-100 ">
                                                <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 2">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2" d="M1 1h16" />
                                                </svg>
                                            </button>
                                            <input type="text" data-input-counter data-stock="{{ $producto->cantidad }}"
                                                class="bg-gray-50 border-x-0 border-gray-300 h-8 text-center text-gray-900 text-sm focus:ring-green-500 focus:border-green-500 block w-full py-2.5"
                                                value="1" required />
                                            <button type="button" data-input-counter-increment="quantity-input"
                                                class="h-8 px-3 bg-gray-100 border border-gray-300 cursor-pointer hover:bg-gray-200 rounded-e-lg focus:ring-gray-100 focus:ring-2 focus:outline-none">
                                                <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2" d="M9 1v16M1 9h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </li>
                                </ul>
                                <div class="flex items-center justify-between gap-4 mt-4">
                                    <p class="text-2xl font-extrabold leading-tight text-gray-900">${{ $producto->precio }}
                                    </p>
                                    <button type="button"
                                        class="add-to-cart inline-flex items-center rounded-lg bg-green-950 cursor-pointer px-5 py-2.5 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300"
                                        data-product-id="{{ $producto->id }}">
                                        <svg class="w-5 h-5 -ms-2 me-2" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                            viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M4 4h1.5L8 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm.75-3H7.5M11 7H6.312M17 4v6m-3-3h6" />
                                        </svg>
                                        Añadir
                                    </button>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <span class="ms-2">No hay en este momento. Vuelva pronto!</span>
            @endif
            <script>
                document.querySelectorAll("[data-input-counter]").forEach((input) => {
                    const decrementButton = input.closest("li").querySelector("[data-input-counter-decrement]");
                    const incrementButton = input.closest("li").querySelector("[data-input-counter-increment]");
                    const stock = parseInt(input.getAttribute("data-stock"));

                    decrementButton.addEventListener("click", function() {
                        let value = parseInt(input.value);
                        if (value > 1) {
                            input.value = value - 1;
                        }
                    });

                    incrementButton.addEventListener("click", function() {
                        let value = parseInt(input.value);
                        if (value < stock) {
                            input.value = value + 1;
                        }
                    });
                });
                document.querySelectorAll(".add-to-cart").forEach(button => {
                    button.addEventListener("click", function() {
                        let productId = this.getAttribute("data-product-id");
                        let quantityInput = this.closest(".p-6").querySelector("[data-input-counter]");
                        let quantity = parseInt(quantityInput.value);

                        fetch("{{ route('carrito.add') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                },
                                body: JSON.stringify({
                                    producto_id: productId,
                                    cantidad: quantity
                                })
                            }).then(response => response.json()).then(data => {
                                if (data.cartCount !== undefined) {
                                    document.querySelector("#cart-counter").textContent = data.cartCount;
                                }
                                alert(data.message);
                            })
                            .catch(error => alert("Error: " + error.message))
                    });
                });
            </script>
    </section>
@endsection
