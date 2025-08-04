@extends('layouts.auth')
@section('title', 'Registrarse')

@section('content')
    <section class="grid h-full place-items-center">
        <div class="absolute bg-gray-100 border cursor-pointer h-fit top-8 right-8 border-green-950">
            <a class="block px-4 py-2" href="{{ route('auth.login') }}">Iniciar sesión</a> <!-- Link to login page -->
        </div>
        <form class="w-full max-w-sm p-8 mx-auto bg-white border-1 rounded-2xl border-green-950" method="POST"
            action="{{ route('register') }}">
            @csrf <!-- CSRF token for security -->
            <div class="mb-5">
                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Nombre
                </label>
                @error('nombre')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
                <input type="text" id="name" name="nombre"
                    class="bg-gray-50 border focus:outline-none border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5"
                    placeholder="Nombre completo" required />

            </div>
            <div class="mb-5">
                <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Email
                </label>
                @error('email')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
                <input type="email" id="email" name="email"
                    class="bg-gray-50 border focus:outline-none border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5"
                    placeholder="email@gmail.com" required />
            </div>
            <div class="mb-5">
                <label for="contraseña" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Contraseña
                </label>
                @error('contraseña')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
                <input type="password" id="contraseña" name="contraseña"
                    class="bg-gray-50 border focus:outline-none border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5"
                    required />
            </div>
            <div class="mb-5">
                <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Confirmar Contraseña
                </label>
                @error('confirmar_contraseña')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
                <input type="password" id="password_confirmation" name="confirmar_contraseña"
                    class="bg-gray-50 border focus:outline-none border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5"
                    required />
            </div>
            <div class="flex items-center justify-between">
                <div class="flex flex-col items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" type="checkbox" name="accept_terms"
                            class="w-4 h-4 border border-gray-300 rounded-sm focus:outline-none bg-gray-50 focus:ring-3 " />
                        <label for="terms" class="text-sm font-medium text-gray-900 ms-2 dark:text-gray-300">Acepto los
                            términos</label>
                    </div>
                    @error('accept_terms')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit"
                    class="text-white bg-green-950 hover:bg-green-800 cursor-pointer focus:ring-4 focus:outline-none  font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center">
                    Registrarse
                </button>
            </div>
        </form>
    </section>
@endsection
