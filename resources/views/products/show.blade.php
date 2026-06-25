@extends('layouts.app')

@section('title', 'Producto: ' . $product->name)

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-primary hover:text-blue-700">
            <i class="fas fa-arrow-left mr-2"></i> Volver a Productos
        </a>
    </div>

    <!-- Información del Producto -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Datos básicos -->
                <div class="md:col-span-2">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
                            <p class="text-sm text-gray-500 mt-1">Código: {{ $product->code }}</p>
                            <p class="text-sm text-gray-500">Categoría: {{ $product->category->name }}</p>
                        </div>
                        <span class="px-3 py-1 text-sm rounded-full {{ $product->stock > $product->min_stock ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $product->stock > $product->min_stock ? 'En Stock' : 'Stock Bajo' }}
                        </span>
                    </div>

                    @if($product->description)
                    <p class="text-gray-600 mt-4">{{ $product->description }}</p>
                    @endif

                    <!-- Precios -->
                    <div class="grid grid-cols-3 gap-4 mt-6">
                        <div class="bg-gray-50 rounded-lg p-3">
                            <p class="text-xs text-gray-500">Precio Compra</p>
                            <p class="font-bold">Bs. {{ number_format($product->purchase_price_bs, 2) }}</p>
                            <p class="text-sm text-gray-500">$ {{ number_format($product->purchase_price_usd, 2) }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <p class="text-xs text-gray-500">Precio Venta</p>
                            <p class="font-bold text-primary">Bs. {{ number_format($product->price_bs, 2) }}</p>
                            <p class="text-sm text-gray-500">$ {{ number_format($product->price_usd, 2) }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <p class="text-xs text-gray-500">Margen Ganancia</p>
                            <p class="font-bold {{ $product->profit_margin_bs > 0 ? 'text-green-600' : 'text-red-600' }}">
                                Bs. {{ number_format($product->profit_margin_bs, 2) }}
                            </p>
                            <p class="text-sm text-gray-500">{{ number_format($product->profit_percentage, 1) }}%</p>
                        </div>
                    </div>
                </div>

                <!-- Stock y Movimientos -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-lg p-6 text-white">
                    <h3 class="text-lg font-semibold mb-4">Estado del Inventario</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-blue-100 text-sm">Stock Actual</p>
                            <p class="text-4xl font-bold">{{ $product->stock }}</p>
                            <p class="text-blue-200 text-xs">Mínimo: {{ $product->min_stock }}</p>
                        </div>
                        
                        <div class="border-t border-blue-400 pt-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-blue-100 text-xs">Entradas Totales</p>
                                    <p class="text-xl font-bold">{{ $stats['total_entradas'] }}</p>
                                </div>
                                <div>
                                    <p class="text-blue-100 text-xs">Salidas Totales</p>
                                    <p class="text-xl font-bold">{{ $stats['total_salidas'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2">
                        <button onclick="document.getElementById('addStockModal').classList.remove('hidden')"
                                class="w-full px-4 py-2 bg-white text-blue-600 rounded-lg font-medium hover:bg-blue-50 transition">
                            <i class="fas fa-plus-circle mr-2"></i> Agregar Stock
                        </button>
                        <button onclick="document.getElementById('adjustStockModal').classList.remove('hidden')"
                                class="w-full px-4 py-2 bg-white/20 text-white rounded-lg font-medium hover:bg-white/30 transition">
                            <i class="fas fa-cog mr-2"></i> Ajustar Stock
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Últimas Ventas de este Producto -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Últimas Ventas con este Producto</h3>
        </div>
        
        @if($salesWithProduct->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Precio Unit.</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acción</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($salesWithProduct as $detail)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            {{ $detail->sale->invoice_number }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $detail->sale->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $detail->sale->client->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-bold">
                            {{ $detail->quantity }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            Bs. {{ number_format($detail->price_bs, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium">
                            Bs. {{ number_format($detail->subtotal_bs, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <a href="{{ route('sales.invoice', $detail->sale) }}" 
                               class="text-primary hover:text-blue-700">
                                <i class="fas fa-file-invoice"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-6 text-center text-gray-500">
            <p>Aún no se han registrado ventas con este producto</p>
        </div>
        @endif
    </div>

    <!-- Historial de Movimientos -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="text-lg font-semibold">Historial de Movimientos</h3>
            
            <!-- Filtros -->
            <form action="{{ route('products.show', $product) }}" method="GET" class="flex space-x-2">
                <select name="type" class="px-3 py-1 border rounded text-sm">
                    <option value="">Todos</option>
                    <option value="entrada" {{ request('type') == 'entrada' ? 'selected' : '' }}>Entradas</option>
                    <option value="salida" {{ request('type') == 'salida' ? 'selected' : '' }}>Salidas</option>
                    <option value="ajuste" {{ request('type') == 'ajuste' ? 'selected' : '' }}>Ajustes</option>
                </select>
                <button type="submit" class="px-3 py-1 bg-primary text-white rounded text-sm">
                    <i class="fas fa-filter"></i>
                </button>
            </form>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock Antes</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock Después</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Referencia</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuario</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Notas</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($movements as $movement)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $movement->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full bg-{{ $movement->movementTypeColor }}-100 text-{{ $movement->movementTypeColor }}-800">
                                <i class="fas {{ $movement->movementTypeIcon }} mr-1"></i>
                                {{ $movement->movementTypeText }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-bold
                            {{ $movement->type == 'entrada' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $movement->type == 'entrada' ? '+' : '-' }}{{ $movement->quantity }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                            {{ $movement->stock_before }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-medium">
                            {{ $movement->stock_after }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($movement->sale_id)
                                <a href="{{ route('sales.invoice', $movement->sale_id) }}" class="text-primary hover:text-blue-700">
                                    {{ $movement->reference }}
                                </a>
                            @else
                                {{ $movement->reference }}
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $movement->user->name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $movement->notes ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                            No hay movimientos registrados
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4">
            {{ $movements->links() }}
        </div>
    </div>
</div>

<!-- Modal Agregar Stock -->
<div id="addStockModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Agregar Stock</h3>
            <button onclick="document.getElementById('addStockModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form action="{{ route('products.add-stock', $product) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad *</label>
                <input type="number" name="quantity" required min="1"
                       class="w-full px-3 py-2 border rounded-lg focus:ring-primary focus:border-primary">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Precio de Compra Bs *</label>
                <input type="number" name="unit_price_bs" required step="0.01" min="0"
                       value="{{ $product->purchase_price_bs }}"
                       class="w-full px-3 py-2 border rounded-lg focus:ring-primary focus:border-primary">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Precio de Compra USD *</label>
                <input type="number" name="unit_price_usd" required step="0.01" min="0"
                       value="{{ $product->purchase_price_usd }}"
                       class="w-full px-3 py-2 border rounded-lg focus:ring-primary focus:border-primary">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
                <textarea name="notes" rows="2"
                          class="w-full px-3 py-2 border rounded-lg focus:ring-primary focus:border-primary"></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('addStockModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-300 rounded-lg">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg">
                    <i class="fas fa-plus mr-2"></i> Agregar Stock
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ajustar Stock -->
<div id="adjustStockModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Ajustar Stock</h3>
            <button onclick="document.getElementById('adjustStockModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
            <p class="text-sm text-yellow-800">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Stock actual: <strong>{{ $product->stock }}</strong>
            </p>
        </div>
        
        <form action="{{ route('products.adjust-stock', $product) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nuevo Stock *</label>
                <input type="number" name="new_stock" required min="0"
                       value="{{ $product->stock }}"
                       class="w-full px-3 py-2 border rounded-lg focus:ring-primary focus:border-primary">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Motivo del Ajuste</label>
                <textarea name="notes" rows="2"
                          class="w-full px-3 py-2 border rounded-lg focus:ring-primary focus:border-primary"
                          placeholder="Ej: Conteo físico, producto dañado, etc."></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('adjustStockModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-300 rounded-lg">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg">
                    <i class="fas fa-cog mr-2"></i> Ajustar Stock
                </button>
            </div>
        </form>
    </div>
</div>
@endsection