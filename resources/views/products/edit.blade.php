@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('products.index') }}" class="text-primary hover:text-blue-700">
            <i class="fas fa-arrow-left mr-2"></i> Volver a Productos
        </a>
        <a href="{{ route('categories.index') }}" class="text-sm text-gray-500 hover:text-primary">
            <i class="fas fa-cog mr-1"></i> Gestionar Categorías
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-900">Editar Producto</h2>
            <span class="px-3 py-1 text-sm rounded-full {{ $product->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                {{ $product->active ? 'Activo' : 'Inactivo' }}
            </span>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Código -->
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Código *</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $product->code) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                    @error('code')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nombre -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Categoría - MEJORADO -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Categoría *
                    </label>
                    <div class="flex space-x-2">
                        <select name="category_id" id="category_id" required
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            <option value="">Seleccionar categoría</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="button" 
                                onclick="openQuickCategoryModal()"
                                class="px-3 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition"
                                title="Agregar nueva categoría">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    @error('category_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Precio Bs -->
                <div>
                    <label for="price_bs" class="block text-sm font-medium text-gray-700 mb-1">Precio Bs *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">Bs.</span>
                        <input type="number" name="price_bs" id="price_bs" value="{{ old('price_bs', $product->price_bs) }}" required
                               step="0.01" min="0"
                               class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                    </div>
                    @error('price_bs')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Precio USD -->
                <div>
                    <label for="price_usd" class="block text-sm font-medium text-gray-700 mb-1">Precio USD *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">$</span>
                        <input type="number" name="price_usd" id="price_usd" value="{{ old('price_usd', $product->price_usd) }}" required
                               step="0.01" min="0"
                               class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                    </div>
                    @error('price_usd')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stock -->
                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stock *</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" required
                           min="0"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                    @error('stock')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stock Mínimo -->
                <div>
                    <label for="min_stock" class="block text-sm font-medium text-gray-700 mb-1">Stock Mínimo *</label>
                    <input type="number" name="min_stock" id="min_stock" value="{{ old('min_stock', $product->min_stock) }}" required
                           min="0"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                    @error('min_stock')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- IVA -->
                <div>
                    <label for="iva_percentage" class="block text-sm font-medium text-gray-700 mb-1">IVA (%) *</label>
                    <div class="relative">
                        <input type="number" name="iva_percentage" id="iva_percentage" value="{{ old('iva_percentage', $product->iva_percentage) }}" required
                               step="0.01" min="0" max="100"
                               class="w-full pr-10 px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500">%</span>
                    </div>
                    @error('iva_percentage')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Imagen -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Imagen</label>
                    @if($product->image)
                        <div class="mb-2">
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="h-20 w-20 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                    @error('image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Descripción -->
            <div class="mt-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botones -->
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('products.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i> Actualizar Producto
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Rápido para Crear Categoría -->
<div id="quickCategoryModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Nueva Categoría Rápida</h3>
            <button onclick="closeQuickCategoryModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="quickCategoryForm">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                <input type="text" name="name" id="quickCategoryName" required
                       class="w-full px-3 py-2 border rounded-lg focus:ring-primary focus:border-primary"
                       placeholder="Nombre de la categoría">
                <p id="quickCategoryError" class="text-red-500 text-xs mt-1 hidden"></p>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                <textarea name="description" id="quickCategoryDescription" rows="2"
                          class="w-full px-3 py-2 border rounded-lg focus:ring-primary focus:border-primary"
                          placeholder="Descripción opcional"></textarea>
            </div>
            
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeQuickCategoryModal()"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                    Cancelar
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i> Agregar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openQuickCategoryModal() {
    document.getElementById('quickCategoryModal').classList.remove('hidden');
    document.getElementById('quickCategoryName').focus();
}

function closeQuickCategoryModal() {
    document.getElementById('quickCategoryModal').classList.add('hidden');
    document.getElementById('quickCategoryName').value = '';
    document.getElementById('quickCategoryDescription').value = '';
    document.getElementById('quickCategoryError').classList.add('hidden');
}

// Manejar envío rápido de categoría
document.getElementById('quickCategoryForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('name', document.getElementById('quickCategoryName').value);
    formData.append('description', document.getElementById('quickCategoryDescription').value);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
    
    try {
        const response = await fetch('{{ route("categories.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Agregar nueva categoría al select
            const select = document.getElementById('category_id');
            const option = new Option(data.category.name, data.category.id);
            select.add(option);
            select.value = data.category.id;
            
            closeQuickCategoryModal();
            
            // Mostrar notificación
            alert('Categoría creada exitosamente');
        } else {
            document.getElementById('quickCategoryError').textContent = data.message;
            document.getElementById('quickCategoryError').classList.remove('hidden');
        }
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('quickCategoryError').textContent = 'Error al crear la categoría';
        document.getElementById('quickCategoryError').classList.remove('hidden');
    }
});

// Cerrar modales con ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeQuickCategoryModal();
    }
});
</script>
@endsection