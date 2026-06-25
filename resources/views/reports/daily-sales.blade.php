@extends('layouts.app')

@section('title', 'Reporte de Ventas Diarias')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Ventas Diarias</h1>
        
        <div class="flex space-x-4">
            <button onclick="window.print()" 
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <i class="fas fa-print mr-2"></i> Imprimir
            </button>
            
            <a href="{{ route('reports.monthly-sales') }}" 
               class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-calendar-alt mr-2"></i> Reporte Mensual
            </a>
        </div>
    </div>

    <!-- Filtro de Fecha -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form action="{{ route('reports.daily-sales') }}" method="GET" class="flex items-center space-x-4">
            <label class="text-sm font-medium text-gray-700">Seleccionar Fecha:</label>
            <input type="date" name="date" value="{{ $date }}" 
                   class="px-4 py-2 border rounded-lg focus:ring-primary focus:border-primary">
            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-search mr-2"></i> Buscar
            </button>
        </form>
    </div>

    <!-- Resumen del Día -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Total Ventas</p>
            <p class="text-3xl font-bold text-primary">{{ $totals['count'] }}</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Total en Bolívares</p>
            <p class="text-3xl font-bold text-green-600">Bs. {{ number_format($totals['total_bs'], 2) }}</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Total en Dólares</p>
            <p class="text-3xl font-bold text-blue-600">$ {{ number_format($totals['total_usd'], 2) }}</p>
        </div>
    </div>

    <!-- Detalle de IVA -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-xs text-gray-500">Subtotal Bs</p>
            <p class="text-lg font-semibold">Bs. {{ number_format($totals['subtotal_bs'], 2) }}</p>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-xs text-gray-500">IVA Bs</p>
            <p class="text-lg font-semibold">Bs. {{ number_format($totals['iva_bs'], 2) }}</p>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-xs text-gray-500">Subtotal $</p>
            <p class="text-lg font-semibold">$ {{ number_format($totals['subtotal_usd'], 2) }}</p>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-xs text-gray-500">IVA $</p>
            <p class="text-lg font-semibold">$ {{ number_format($totals['iva_usd'], 2) }}</p>
        </div>
    </div>

    <!-- Listado de Ventas -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Ventas del {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hora</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cajero</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal Bs</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">IVA Bs</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Bs</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total $</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acción</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($sales as $sale)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            {{ $sale->invoice_number }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $sale->created_at->format('H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $sale->client->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $sale->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            {{ number_format($sale->subtotal_bs, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            {{ number_format($sale->iva_bs, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold">
                            {{ number_format($sale->total_bs, 2) }}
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
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                            No hay ventas registradas para esta fecha
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($sales->count() > 0)
                <tfoot class="bg-gray-50 font-bold">
                    <tr>
                        <td colspan="4" class="px-6 py-3 text-right">Totales:</td>
                        <td class="px-6 py-3 text-right">Bs. {{ number_format($totals['subtotal_bs'], 2) }}</td>
                        <td class="px-6 py-3 text-right">Bs. {{ number_format($totals['iva_bs'], 2) }}</td>
                        <td class="px-6 py-3 text-right">Bs. {{ number_format($totals['total_bs'], 2) }}</td>
                        <td class="px-6 py-3 text-right">$ {{ number_format($totals['total_usd'], 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection