@extends('layouts.app')

@section('title', 'Categorias')

@section('content')
    <div class="container mx-auto">
        <h1 class="mb-4 text-2xl font-bold leading-none text-gray-700">Listado de categorias</h1>

        {{-- Livewire search with results --}}
        <livewire:category-search />
    </div>
@endsection
