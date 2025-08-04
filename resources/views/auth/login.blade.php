@extends('layouts.auth')
@section('title', 'Login')

@section('content')
    <section class="grid h-full place-items-center">
        <div class="absolute bg-gray-100 border cursor-pointer top-8 right-8 border-green-950">
            <a class="block px-4 py-2" href="{{ route('auth.register') }}">Registrarse</a>
        </div>
        <form action="{{ route('login') }}" method="POST"
            class="w-full max-w-sm p-8 mx-auto bg-white border-1 rounded-2xl border-green-950">
            @method('POST')
            @csrf
            <div class="mb-5">
                <label for="email"
                    class="flex justify-between gap-2 mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Email @error('email')
                        <div class="text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </label>
                <input type="email" id="email" name="email"
                    class="bg-gray-50 border focus:outline-none border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 "
                    placeholder="email@gmail.com" required />
            </div>
            <div class="mb-5">
                <label for="contraseña" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Contraseña</label>
                <input type="password" id="contraseña" name="contraseña"
                    class="bg-gray-50 border focus:outline-none border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 "
                    required />
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="remember" type="checkbox" name="recordarme"
                            class="w-4 h-4 border border-gray-300 rounded-sm focus:outline-none bg-gray-50 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 " />
                    </div>
                    <label for="remember" class="text-sm font-medium text-gray-900 ms-2 dark:text-gray-300">Recordarme
                    </label>
                </div>
                <button type="submit"
                    class="text-white bg-green-950 hover:bg-green-800 cursor-pointer focus:ring-4 focus:outline-none font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center ">Ingresar</button>
            </div>
        </form>

    </section>
@endsection
