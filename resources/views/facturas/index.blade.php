@extends('layouts.app')

@section('title', 'Pedidos')

@section('content')
    <div class="container mx-auto">
        @if (session()->has('message'))
            <div class="p-4 mb-4 text-green-600 bg-green-100 border border-green-400 rounded-lg">
                {{ session()->get('message') }}
            </div>
        @endif
        <h1 class="mb-4 text-2xl font-bold leading-none text-gray-700">Listado de Facturas</h1>

        {{-- Livewire search with results --}}
        <livewire:invoices-search />
    </div>
@endsection
