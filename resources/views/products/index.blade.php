@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Productos</h1>
        <a href="{{ route('products.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i> Nuevo Producto
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-lg shadow">
        <!-- Filtros -->
        <div class="p-4 border-b">
            <form action="{{ route('products.index') }}" method="GET" class="flex space-x-4">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Buscar producto..." 
                       class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                
                <select name="category" class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-search mr-2"></i> Buscar
                </button>
            </form>
        </div>

        <!-- Tabla de productos -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoría</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">P. Compra</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">P. Venta</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $product->code }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                            @if($product->description)
                            <div class="text-xs text-gray-500">{{ Str::limit($product->description, 50) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $product->category->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            <div>Bs. {{ number_format($product->purchase_price_bs, 2) }}</div>
                            <div class="text-xs text-gray-400">$ {{ number_format($product->purchase_price_usd, 2) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium">
                            <div>Bs. {{ number_format($product->price_bs, 2) }}</div>
                            <div class="text-xs text-gray-400">$ {{ number_format($product->price_usd, 2) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="text-sm font-bold {{ $product->stock <= $product->min_stock ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $product->stock }}
                            </div>
                            @if($product->stock <= $product->min_stock)
                            <span class="text-xs text-red-500">Mín: {{ $product->min_stock }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($product->stock <= 0)
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Agotado</span>
                            @elseif($product->stock <= $product->min_stock)
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Bajo</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Normal</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex items-center justify-center space-x-2">
                                <!-- Botón Ver Detalle (NUEVO) -->
                                <a href="{{ route('products.show', $product) }}" 
                                   class="text-green-600 hover:text-green-900 p-1 rounded hover:bg-green-50 transition"
                                   title="Ver historial de movimientos">
                                    <i class="fas fa-chart-line"></i>
                                </a>
                                
                                <!-- Botón Editar -->
                                <a href="{{ route('products.edit', $product) }}" 
                                   class="text-blue-600 hover:text-blue-900 p-1 rounded hover:bg-blue-50 transition"
                                   title="Editar producto">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Botón Desactivar -->
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-900 p-1 rounded hover:bg-red-50 transition"
                                            title="Desactivar producto"
                                            onclick="return confirm('¿Está seguro de desactivar este producto?')">
                                        <i class="fas fa-toggle-off"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-box-open text-4xl mb-2"></i>
                            <p class="text-lg">No se encontraron productos</p>
                            <a href="{{ route('products.create') }}" class="text-primary hover:text-blue-700 mt-2 inline-block">
                                Crear primer producto
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if($products->hasPages())
        <div class="p-4 border-t">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection