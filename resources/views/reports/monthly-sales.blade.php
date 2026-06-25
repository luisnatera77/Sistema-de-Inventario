@extends('layouts.app')

@section('title', 'Reporte de Ventas Mensuales')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Ventas Mensuales</h1>
        
        <div class="flex space-x-4">
            <button onclick="window.print()" 
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <i class="fas fa-print mr-2"></i> Imprimir
            </button>
            
            <a href="{{ route('reports.daily-sales') }}" 
               class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-calendar-day mr-2"></i> Reporte Diario
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form action="{{ route('reports.monthly-sales') }}" method="GET" class="flex items-center space-x-4">
            <label class="text-sm font-medium text-gray-700">Mes:</label>
            <select name="month" class="px-4 py-2 border rounded-lg focus:ring-primary focus:border-primary">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->monthName }}
                    </option>
                @endforeach
            </select>
            
            <label class="text-sm font-medium text-gray-700">Año:</label>
            <select name="year" class="px-4 py-2 border rounded-lg focus:ring-primary focus:border-primary">
                @foreach(range(date('Y') - 2, date('Y')) as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
            
            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-search mr-2"></i> Buscar
            </button>
        </form>
    </div>

    <!-- Resumen Mensual -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Total Ventas</p>
            <p class="text-3xl font-bold text-primary">{{ $totals['count'] }}</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Total Bs</p>
            <p class="text-3xl font-bold text-green-600">Bs. {{ number_format($totals['total_bs'], 2) }}</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Total $</p>
            <p class="text-3xl font-bold text-blue-600">$ {{ number_format($totals['total_usd'], 2) }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500">Promedio por Venta</p>
            <p class="text-3xl font-bold text-purple-600">Bs. {{ number_format($totals['average_sale_bs'], 2) }}</p>
        </div>
    </div>

    <!-- Ventas por Día -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Resumen por Día</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Bs</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total $</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($dailyTotals as $date => $data)
                    <tr>
                        <td class="px-6 py-3 text-sm">{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</td>
                        <td class="px-6 py-3 text-sm text-center">{{ $data['count'] }}</td>
                        <td class="px-6 py-3 text-sm text-right font-medium">Bs. {{ number_format($data['total_bs'], 2) }}</td>
                        <td class="px-6 py-3 text-sm text-right">$ {{ number_format($data['total_usd'], 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 font-bold">
                    <tr>
                        <td class="px-6 py-3 text-right">Totales:</td>
                        <td class="px-6 py-3 text-center">{{ $totals['count'] }}</td>
                        <td class="px-6 py-3 text-right">Bs. {{ number_format($totals['total_bs'], 2) }}</td>
                        <td class="px-6 py-3 text-right">$ {{ number_format($totals['total_usd'], 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection