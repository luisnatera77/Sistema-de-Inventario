@extends('layouts.app')

@section('title', 'Tasas de Cambio')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tasas de Cambio</h1>
            <p class="text-sm text-gray-500 mt-1">Gestión de tasas de cambio Bs/USD</p>
        </div>
        <button onclick="openCreateModal()"
                class="inline-flex items-center px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i> Nueva Tasa
        </button>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    </div>
    @endif

    <!-- Tasa Actual - Destacada -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">TASA DE CAMBIO ACTUAL</p>
                <p class="text-5xl font-bold mt-2">Bs. {{ number_format($currentRate, 2) }}</p>
                <p class="text-blue-200 mt-1">Por Dólar Estadounidense (USD)</p>
                <p class="text-blue-100 text-sm mt-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Esta tasa se usará para todas las nuevas ventas
                </p>
            </div>
            <div class="hidden md:block text-8xl opacity-20">
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>
    </div>

    <!-- Historial de Tasas -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-history mr-2 text-gray-500"></i>Historial de Tasas
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Tasa (Bs/$)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registrada por</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Registro</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($rates as $rate)
                    <tr class="hover:bg-gray-50 transition {{ $rate->active ? 'bg-green-50' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">
                                {{ $rate->date->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span class="text-lg font-bold text-gray-900">
                                {{ number_format($rate->rate, 2) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center mr-2">
                                    <i class="fas fa-user text-gray-500 text-xs"></i>
                                </div>
                                {{ $rate->user->name }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($rate->active)
                                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-800 font-medium">
                                    <i class="fas fa-check-circle mr-1"></i> Activa
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                    <i class="fas fa-clock mr-1"></i> Inactiva
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $rate->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <!-- Botón Editar -->
                                <button onclick="openEditModal({{ $rate->id }}, {{ $rate->rate }}, '{{ $rate->date->format('Y-m-d') }}')"
                                        class="text-blue-600 hover:text-blue-900 p-2 rounded hover:bg-blue-50 transition"
                                        title="Editar tasa">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <!-- Botón Activar (si está inactiva) -->
                                @if(!$rate->active)
                                <form action="{{ route('exchange-rates.activate', $rate) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="text-green-600 hover:text-green-900 p-2 rounded hover:bg-green-50 transition"
                                            title="Activar esta tasa"
                                            onclick="return confirm('¿Activar esta tasa? Se desactivará la tasa actual.')">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                </form>
                                @endif
                                
                                <!-- Botón Eliminar -->
                                <form action="{{ route('exchange-rates.destroy', $rate) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-900 p-2 rounded hover:bg-red-50 transition"
                                            title="Eliminar tasa"
                                            onclick="return confirm('¿Está seguro de eliminar esta tasa?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-exchange-alt text-4xl mb-3"></i>
                            <p class="text-lg">No hay tasas registradas</p>
                            <button onclick="openCreateModal()" class="text-primary hover:text-blue-700 mt-2 font-medium">
                                <i class="fas fa-plus mr-1"></i> Registrar primera tasa
                            </button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($rates->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $rates->links() }}
        </div>
        @endif
    </div>

    <!-- Información Importante -->
    <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-start">
            <i class="fas fa-lightbulb text-yellow-600 text-xl mr-3 mt-1"></i>
            <div>
                <h4 class="font-semibold text-yellow-800 mb-1">Información Importante</h4>
                <ul class="text-sm text-yellow-700 space-y-1">
                    <li>• La tasa activa se usará para todas las nuevas ventas.</li>
                    <li>• Las ventas ya realizadas mantienen la tasa con la que fueron registradas.</li>
                    <li>• Solo puede haber una tasa activa a la vez.</li>
                    <li>• Al crear una nueva tasa para hoy, se actualizará automáticamente.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear/Editar Tasa -->
<div id="rateModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-900">
                <i class="fas fa-exchange-alt mr-2 text-primary"></i>Nueva Tasa de Cambio
            </h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form id="rateForm" method="POST">
            @csrf
            <div id="methodField"></div>
            <input type="hidden" id="rateId" name="rate_id">
            
            <!-- Tasa -->
            <div class="mb-4">
                <label for="rateInput" class="block text-sm font-medium text-gray-700 mb-1">
                    Tasa de Cambio (Bs por $) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold">Bs.</span>
                    </div>
                    <input type="number" 
                           name="rate" 
                           id="rateInput" 
                           required 
                           step="0.01" 
                           min="0.01"
                           class="pl-12 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-lg font-bold"
                           placeholder="35.70">
                </div>
                <p class="text-xs text-gray-500 mt-1">Ingrese el valor de la tasa en Bolívares por cada Dólar</p>
            </div>
            
            <!-- Fecha -->
            <div class="mb-4" id="dateField">
                <label for="dateInput" class="block text-sm font-medium text-gray-700 mb-1">
                    Fecha <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-calendar text-gray-400"></i>
                    </div>
                    <input type="date" 
                           name="date" 
                           id="dateInput" 
                           required
                           max="{{ date('Y-m-d') }}"
                           value="{{ date('Y-m-d') }}"
                           class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
                <p class="text-xs text-gray-500 mt-1">No se permiten fechas futuras</p>
            </div>
            
            <!-- Aviso -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                <p class="text-sm text-blue-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    <span id="modalInfoText">Al registrar una nueva tasa, se convertirá en la tasa activa del sistema.</span>
                </p>
            </div>
            
            <!-- Botones -->
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeModal()"
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button type="submit"
                        class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition font-medium">
                    <i class="fas fa-save mr-2"></i> Guardar Tasa
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Abrir modal para crear nueva tasa
function openCreateModal() {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle mr-2 text-primary"></i>Nueva Tasa de Cambio';
    document.getElementById('rateForm').action = '{{ route("exchange-rates.store") }}';
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('dateField').style.display = 'block';
    document.getElementById('rateInput').value = '';
    document.getElementById('dateInput').value = '{{ date("Y-m-d") }}';
    document.getElementById('modalInfoText').textContent = 'Al registrar una nueva tasa, se convertirá en la tasa activa del sistema.';
    document.getElementById('rateModal').classList.remove('hidden');
    document.getElementById('rateInput').focus();
}

// Abrir modal para editar tasa
function openEditModal(id, rate, date) {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit mr-2 text-blue-600"></i>Editar Tasa de Cambio';
    document.getElementById('rateForm').action = '/exchange-rates/' + id;
    document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('dateField').style.display = 'none';
    document.getElementById('rateInput').value = rate;
    document.getElementById('modalInfoText').textContent = 'Solo puede modificar el valor de la tasa. La fecha no se puede cambiar.';
    document.getElementById('rateModal').classList.remove('hidden');
    document.getElementById('rateInput').focus();
    document.getElementById('rateInput').select();
}

// Cerrar modal
function closeModal() {
    document.getElementById('rateModal').classList.add('hidden');
}

// Cerrar con ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});

// Cerrar al hacer clic fuera
document.getElementById('rateModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endsection