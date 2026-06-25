@extends('layouts.app')

@section('title', 'Reporte de Ganancias')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Reporte de Ganancias y Pérdidas</h1>
        <div class="flex space-x-3">
            <button onclick="window.print()" 
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <i class="fas fa-print mr-2"></i> Imprimir
            </button>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form action="{{ route('reports.profits') }}" method="GET" class="flex flex-wrap items-center gap-4">
            <div>
                <label class="text-sm font-medium text-gray-700">Desde</label>
                <input type="date" name="start_date" value="{{ request('start_date', now()->startOfMonth()->toDateString()) }}"
                       class="px-4 py-2 border rounded-lg focus:ring-primary focus:border-primary">
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">Hasta</label>
                <input type="date" name="end_date" value="{{ request('end_date', now()->toDateString()) }}"
                       class="px-4 py-2 border rounded-lg focus:ring-primary focus:border-primary">
            </div>
            <div class="flex items-end">
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-search mr-2"></i> Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Resumen General -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Ventas Totales -->
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Ventas Totales</p>
            <p class="text-3xl font-bold text-primary">Bs. {{ number_format($totalSales, 2) }}</p>
        </div>

        <!-- Costos Totales -->
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Costos Totales</p>
            <p class="text-3xl font-bold text-orange-600">Bs. {{ number_format($totalCosts, 2) }}</p>
        </div>

        <!-- Ganancia Neta -->
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Ganancia Neta</p>
            <p class="text-3xl font-bold {{ $totalProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                Bs. {{ number_format($totalProfit, 2) }}
            </p>
        </div>
    </div>

    <!-- Gráfico de Ganancias -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">Margen de Ganancia por Producto</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ventas</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Costo Total</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ganancia</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Margen %</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($productProfits as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            {{ $item->name }}
                            <span class="text-xs text-gray-500">({{ $item->code }})</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            Bs. {{ number_format($item->total_sales, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            Bs. {{ number_format($item->total_cost, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold
                            {{ $item->total_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            Bs. {{ number_format($item->total_profit, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            {{ number_format($item->profit_percentage, 1) }}%
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($item->total_profit > 0)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    <i class="fas fa-arrow-up mr-1"></i> Ganancia
                                </span>
                            @elseif($item->total_profit < 0)
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                    <i class="fas fa-arrow-down mr-1"></i> Pérdida
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                    Equilibrio
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection