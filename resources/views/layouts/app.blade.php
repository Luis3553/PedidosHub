<!DOCTYPE html>
<html>

<head>
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/header.js'])
    @livewireStyles
    @livewireScripts
</head>

<body class="flex">
    <div class="flex flex-col">
        <div class="h-[70px] bg-green-950/50 border-r-2 border-dotted border-gray-300 flex items-center justify-center">
            <span class="text-3xl font-extrabold text-gray-100"
                style="text-stroke: 1px black; -webkit-text-stroke: 1px green;">PedidoHub</span>
        </div>
        <div class="navbar">
            <ul>
                <li>
                    <div class="overflow-hidden group">
                        <div class="menu-title">
                            <i class="mr-2 mgc_home_3_line"></i>Menú
                            <i
                                class="inline-block transition-all duration-200 mgc_right_line group-hover:rotate-90 ms-auto"></i>
                        </div>
                        <ul class="grid grid-rows-[0fr] transition-all duration-200 group-hover:grid-rows-[1fr]">
                            <div class="overflow-hidden">
                                <a href="/comprar">
                                    <li class="border-t-2 border-gray-100 sub-menu">
                                        <i class="mr-1 mgc_shopping_cart_2_line"></i>Comprar
                                    </li>
                                </a>
                                <a href="/pedidos">
                                    <li class="border-gray-100 sub-menu">
                                        <i class="mr-1 mgc_clipboard_line"></i>Pedidos
                                    </li>
                                </a>
                                @role('admin')
                                    <a href="/facturas">
                                        <li class="sub-menu">
                                            <i class="mr-1 mgc_bill_2_line"></i>Facturas
                                        </li>
                                    </a>
                                @endrole
                            </div>
                        </ul>
                    </div>
                </li>
                @role('admin')
                    <li>
                        <div class="overflow-hidden group">
                            <div class="menu-title">
                                <i class="mr-2 mgc_layout_11_line"></i>Catálogo
                                <i
                                    class="inline-block transition-all duration-200 mgc_right_line group-hover:rotate-90 ms-auto"></i>
                            </div>
                            <ul class="grid grid-rows-[0fr] transition-all duration-200 group-hover:grid-rows-[1fr]">
                                <div class="overflow-hidden">
                                    <a href="/productos">
                                        <li class="border-t-2 border-gray-100 sub-menu">
                                            <i class="mr-1 mgc_layout_grid_line"></i>Productos
                                        </li>
                                    </a>
                                    <a href="/categorias">
                                        <li class="sub-menu">
                                            <i class="mr-1 mgc_tag_line"></i>Categorías
                                        </li>
                                    </a>
                                </div>
                            </ul>
                        </div>
                    </li>
                @endrole
            </ul>
        </div>
    </div>
    <div class="flex flex-col grow">
        <header class="bg-green-950/50 text-white h-[70px]">
            <nav class="flex items-center justify-end h-[70px]">
                <div class="relative grid me-5 place-items-center size-13">
                    <a href="/carrito">
                        <i class="absolute inset-0 text-[52px] cursor-pointer mgc_shopping_cart_1_fill" title="Carrito">

                        </i>
                        <div id="cart-counter"
                            class="absolute inset-0 grid place-items-center text-lg font-bold rounded-full  text-[#81968a]  "
                            style="font-family: arial;">
                            {{ session('cart', 0) }}
                        </div>
                    </a>
                </div>
                <div class="relative flex items-center justify-center mr-4 rounded-full size-10">
                    <i id="user-profile-icon" class="text-5xl cursor-pointer group mgc_user_4_fill">
                    </i>
                    <div id="menu-user" class="absolute right-0 hidden -bottom-12">
                        <ul class="bg-white border border-green-950">
                            <li class="text-base text-gray-700 cursor-pointer hover:bg-gray-200">
                                <form class="cursor-pointer" method="POST" action="{{ route('auth.logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full px-8 py-2 text-left cursor-pointer">Salir</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <div class="p-8 overflow-y-auto bg-gray-200 grow">
            @yield('content')
        </div>
    </div>
</body>

</html>
