@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="container mx-auto">
        <h1 class="mb-4 text-2xl font-bold leading-none text-gray-700">Listado de productos</h1>

        {{-- Livewire search with results --}}
        <livewire:product-search />
    </div>
@endsection
