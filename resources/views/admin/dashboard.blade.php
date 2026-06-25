@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Panel de Administración</h1>

    <!-- Tarjetas de Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Ventas del Día -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                    <i class="fas fa-calendar-day text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Ventas Hoy</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $todayStats['count'] }}</p>
                    <p class="text-sm text-gray-500">Bs. {{ number_format($todayStats['total_bs'], 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Ventas del Mes -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                    <i class="fas fa-calendar-alt text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Ventas del Mes</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $monthStats['count'] }}</p>
                    <p class="text-sm text-gray-500">Bs. {{ number_format($monthStats['total_bs'], 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Productos -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                    <i class="fas fa-boxes text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Productos</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalProducts }}</p>
                    <p class="text-sm {{ $lowStockProducts > 0 ? 'text-red-500' : 'text-green-500' }}">
                        {{ $lowStockProducts }} bajo stock
                    </p>
                </div>
            </div>
        </div>

        <!-- Tasa de Cambio -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                    <i class="fas fa-dollar-sign text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Tasa Actual</p>
                    <p class="text-2xl font-bold text-gray-900">Bs. {{ number_format($currentRate, 2) }}</p>
                    <p class="text-sm text-gray-500">Por Dólar</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos y Tablas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Ventas de los últimos 7 días -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ventas Últimos 7 Días</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="pb-2">Fecha</th>
                            <th class="pb-2 text-right">Cantidad</th>
                            <th class="pb-2 text-right">Total Bs</th>
                            <th class="pb-2 text-right">Total $</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($salesByDay as $day)
                        <tr>
                            <td class="py-2 text-sm">{{ \Carbon\Carbon::parse($day->date)->format('d/m/Y') }}</td>
                            <td class="py-2 text-sm text-right">{{ $day->count }}</td>
                            <td class="py-2 text-sm text-right font-medium">Bs. {{ number_format($day->total_bs, 2) }}</td>
                            <td class="py-2 text-sm text-right">$ {{ number_format($day->total_usd, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">No hay ventas en este período</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Últimas Ventas -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Últimas Ventas</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="pb-2">Factura</th>
                            <th class="pb-2">Cliente</th>
                            <th class="pb-2 text-right">Total Bs</th>
                            <th class="pb-2 text-right">Total $</th>
                            <th class="pb-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($lastSales as $sale)
                        <tr>
                            <td class="py-2 text-sm font-medium">{{ $sale->invoice_number }}</td>
                            <td class="py-2 text-sm">{{ $sale->client->name }}</td>
                            <td class="py-2 text-sm text-right">Bs. {{ number_format($sale->total_bs, 2) }}</td>
                            <td class="py-2 text-sm text-right">$ {{ number_format($sale->total_usd, 2) }}</td>
                            <td class="py-2 text-right">
                                <a href="{{ route('sales.invoice', $sale) }}" class="text-primary hover:text-blue-700">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500">No hay ventas registradas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Accesos Rápidos -->
    <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('products.index') }}" 
           class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition-shadow">
            <i class="fas fa-box text-3xl text-blue-600 mb-3"></i>
            <p class="font-medium text-gray-900">Productos</p>
        </a>
        
        <a href="{{ route('clients.index') }}" 
           class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition-shadow">
            <i class="fas fa-users text-3xl text-green-600 mb-3"></i>
            <p class="font-medium text-gray-900">Clientes</p>
        </a>
        
        <a href="{{ route('reports.daily-sales') }}" 
           class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition-shadow">
            <i class="fas fa-chart-bar text-3xl text-yellow-600 mb-3"></i>
            <p class="font-medium text-gray-900">Reportes</p>
        </a>
        
        <a href="{{ route('exchange-rates.index') }}" 
           class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition-shadow">
            <i class="fas fa-exchange-alt text-3xl text-purple-600 mb-3"></i>
            <p class="font-medium text-gray-900">Tasas</p>
        </a>
         <!-- NUEVO: Gestión de Usuarios -->
            <a href="{{ route('admin.users') }}" 
               class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition transform hover:-translate-y-1 border-2 border-primary/20 hover:border-primary">
                <i class="fas fa-users-cog text-3xl text-red-600 mb-3"></i>
                <p class="font-medium text-gray-900">Usuarios</p>
                <p class="text-xs text-gray-500 mt-1">Gestionar accesos</p>
            </a>
    </div>
</div>
@endsection