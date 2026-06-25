@extends('layouts.app')

@section('title', 'Panel de Cajero')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Panel de Cajero</h1>

    <!-- Tarjetas de Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Ventas del Día -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                    <i class="fas fa-calendar-day text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Mis Ventas Hoy</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $todayStats['count'] }}</p>
                    <p class="text-sm text-gray-500">Bs. {{ number_format($todayStats['total_bs'], 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Total en USD -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                    <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total USD Hoy</p>
                    <p class="text-2xl font-bold text-gray-900">$ {{ number_format($todayStats['total_usd'], 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Tasa de Cambio -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                    <i class="fas fa-exchange-alt text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Tasa Actual</p>
                    <p class="text-2xl font-bold text-gray-900">Bs. {{ number_format($currentRate, 2) }}</p>
                    <p class="text-sm text-gray-500">Por Dólar</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Acceso Rápido al POS -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg shadow-lg p-8 mb-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-2">Punto de Venta</h2>
                <p class="text-blue-100">Realiza ventas de forma rápida y sencilla</p>
            </div>
            <a href="{{ route('pos.index') }}" 
               class="px-6 py-3 bg-white text-blue-600 rounded-lg font-bold hover:bg-blue-50 transition">
                <i class="fas fa-cash-register mr-2"></i> Ir al POS
            </a>
        </div>
    </div>

    <!-- Últimas Ventas -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold text-gray-900">Mis Últimas Ventas</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Bs</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total $</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acción</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($lastSales as $sale)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            {{ $sale->invoice_number }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $sale->client->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $sale->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium">
                            Bs. {{ number_format($sale->total_bs, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            $ {{ number_format($sale->total_usd, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <a href="{{ route('sales.invoice', $sale) }}" class="text-primary hover:text-blue-700">
                                <i class="fas fa-file-invoice"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            No has realizado ventas hoy
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection