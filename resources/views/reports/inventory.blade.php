@extends('layouts.app')

@section('title', 'Reporte de Inventario')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Reporte de Inventario</h1>
        <button onclick="window.print()" 
                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            <i class="fas fa-print mr-2"></i> Imprimir
        </button>
    </div>

    <!-- Resumen -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Total Productos</p>
            <p class="text-3xl font-bold text-primary">{{ $products->count() }}</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Valor del Inventario Bs</p>
            <p class="text-3xl font-bold text-green-600">Bs. {{ number_format($totalValueBs, 2) }}</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Valor del Inventario $</p>
            <p class="text-3xl font-bold text-blue-600">$ {{ number_format($totalValueUsd, 2) }}</p>
        </div>
    </div>

    <!-- Productos con Bajo Stock -->
    @if($lowStock->count() > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <h3 class="text-lg font-semibold text-yellow-800 mb-2">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            Productos con Bajo Stock ({{ $lowStock->count() }})
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
            @foreach($lowStock as $product)
            <span class="text-sm text-yellow-700">{{ $product->name }} ({{ $product->stock }})</span>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Listado Completo -->
    <div class="bg-white rounded-lg shadow">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Código</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Precio Bs</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Precio $</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valor Bs</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valor $</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($products as $product)
                    <tr class="{{ $product->stock <= $product->min_stock ? 'bg-yellow-50' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            {{ $product->code }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $product->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $product->category->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            {{ number_format($product->price_bs, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            {{ number_format($product->price_usd, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span class="px-2 py-1 text-xs rounded-full
                                @if($product->stock <= 0) bg-red-100 text-red-800
                                @elseif($product->stock <= $product->min_stock) bg-yellow-100 text-yellow-800
                                @else bg-green-100 text-green-800
                                @endif">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium">
                            Bs. {{ number_format($product->price_bs * $product->stock, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            $ {{ number_format($product->price_usd * $product->stock, 2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection