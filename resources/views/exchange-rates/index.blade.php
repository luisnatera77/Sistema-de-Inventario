@extends('layouts.app')

@section('title', 'Tasas de Cambio')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tasas de Cambio</h1>
        <button onclick="document.getElementById('createRateModal').classList.remove('hidden')"
                class="inline-flex items-center px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i> Nueva Tasa
        </button>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <!-- Tasa Actual -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90">Tasa de Cambio Actual</p>
                <p class="text-4xl font-bold">Bs. {{ number_format($currentRate, 2) }}</p>
                <p class="text-sm opacity-90 mt-1">Por Dólar Estadounidense</p>
            </div>
            <div class="text-6xl opacity-50">
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>
    </div>

    <!-- Historial de Tasas -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Historial de Tasas</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tasa (Bs/$)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registrado por</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($rates as $rate)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $rate->date->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold">
                            {{ number_format($rate->rate, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $rate->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $rate->active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $rate->active ? 'Activa' : 'Inactiva' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                            <button onclick="editRate({{ $rate->id }}, {{ $rate->rate }})" 
                                    class="text-primary hover:text-blue-900 mr-3">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('exchange-rates.destroy', $rate) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('¿Eliminar esta tasa?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No hay tasas registradas
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $rates->links() }}
        </div>
    </div>
</div>

<!-- Modal Nueva Tasa -->
<div id="createRateModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium">Nueva Tasa de Cambio</h3>
            <button onclick="document.getElementById('createRateModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
      <!-- En el modal de nueva tasa, agregar validación de fecha -->
<form action="{{ route('exchange-rates.store') }}" method="POST">
    @csrf
    
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Tasa (Bs por $) *</label>
        <input type="number" name="rate" required step="0.01" min="0.01"
               class="w-full px-3 py-2 border rounded-lg focus:ring-primary focus:border-primary"
               placeholder="Ej: 35.70">
    </div>
    
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha *</label>
        <input type="date" name="date" required 
               value="{{ date('Y-m-d') }}"
               max="{{ date('Y-m-d') }}"
               class="w-full px-3 py-2 border rounded-lg focus:ring-primary focus:border-primary">
        <p class="text-xs text-gray-500 mt-1">No se permiten fechas futuras</p>
    </div>
    
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
        <p class="text-sm text-yellow-800">
            <i class="fas fa-info-circle mr-1"></i>
            <strong>Importante:</strong> La nueva tasa no afectará las ventas ya registradas. 
            Cada venta mantiene la tasa con la que fue realizada.
        </p>
    </div>
    
    <div class="flex justify-end space-x-2">
        <button type="button" onclick="document.getElementById('createRateModal').classList.add('hidden')"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
            Cancelar
        </button>
        <button type="submit"
                class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
            <i class="fas fa-save mr-2"></i> Guardar Tasa
        </button>
    </div>
</form>
    </div>
</div>
@endsection