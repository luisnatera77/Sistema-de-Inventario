@extends('layouts.app')

@section('title', 'Nuevo Producto')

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
        <div class="px-6 py-4 border-b">
            <h2 class="text-xl font-bold text-gray-900">Nuevo Producto</h2>
            <p class="text-sm text-gray-500 mt-1">Complete la información del producto incluyendo precios de compra y venta</p>
        </div>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="p-6" x-data="productForm()">
            @csrf
            
            <!-- Sección: Información Básica -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">
                    <i class="fas fa-info-circle mr-2 text-primary"></i>Información Básica
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Código -->
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Código *</label>
                        <input type="text" name="code" id="code" value="{{ old('code') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                               placeholder="PROD-001">
                        @error('code')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nombre -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                               placeholder="Nombre del producto">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Categoría -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                        <div class="flex space-x-2">
                            <select name="category_id" id="category_id" required
                                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                                <option value="">Seleccionar categoría</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" onclick="openQuickCategoryModal()"
                                    class="px-3 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition"
                                    title="Agregar nueva categoría">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        @error('category_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Descripción -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                        <textarea name="description" id="description" rows="2"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                                  placeholder="Descripción del producto">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Sección: Precios y Ganancias -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">
                    <i class="fas fa-dollar-sign mr-2 text-green-600"></i>Precios y Cálculo de Ganancias
                </h3>
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-600 mt-0.5 mr-2"></i>
                        <p class="text-sm text-blue-800">
                            Ingrese el precio de compra y venta. El sistema calculará automáticamente el margen de ganancia.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Precio de Compra Bs -->
                    <div x-data="{ focused: false }">
                        <label for="purchase_price_bs" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-shopping-cart text-gray-400 mr-1"></i>Precio de Compra Bs *
                        </label>
                        <div class="relative" :class="{ 'ring-2 ring-primary rounded-lg': focused }">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-medium">Bs.</span>
                            <input type="number" 
                                   name="purchase_price_bs" 
                                   id="purchase_price_bs" 
                                   x-model="purchasePriceBs"
                                   @focus="focused = true" 
                                   @blur="focused = false; calculateProfit()"
                                   value="{{ old('purchase_price_bs') }}" 
                                   required
                                   step="0.01" 
                                   min="0"
                                   class="pl-12 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                                   placeholder="0.00">
                        </div>
                        @error('purchase_price_bs')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Precio de Compra USD -->
                    <div x-data="{ focused: false }">
                        <label for="purchase_price_usd" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-shopping-cart text-gray-400 mr-1"></i>Precio de Compra USD *
                        </label>
                        <div class="relative" :class="{ 'ring-2 ring-primary rounded-lg': focused }">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-medium">$</span>
                            <input type="number" 
                                   name="purchase_price_usd" 
                                   id="purchase_price_usd" 
                                   x-model="purchasePriceUsd"
                                   @focus="focused = true" 
                                   @blur="focused = false; calculateProfit()"
                                   value="{{ old('purchase_price_usd') }}" 
                                   required
                                   step="0.01" 
                                   min="0"
                                   class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                                   placeholder="0.00">
                        </div>
                        @error('purchase_price_usd')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Precio de Venta Bs -->
                    <div x-data="{ focused: false }">
                        <label for="price_bs" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-tag text-gray-400 mr-1"></i>Precio de Venta Bs *
                        </label>
                        <div class="relative" :class="{ 'ring-2 ring-primary rounded-lg': focused }">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-medium">Bs.</span>
                            <input type="number" 
                                   name="price_bs" 
                                   id="price_bs" 
                                   x-model="salePriceBs"
                                   @focus="focused = true" 
                                   @blur="focused = false; calculateProfit()"
                                   value="{{ old('price_bs') }}" 
                                   required
                                   step="0.01" 
                                   min="0"
                                   class="pl-12 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                                   placeholder="0.00">
                        </div>
                        @error('price_bs')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Precio de Venta USD -->
                    <div x-data="{ focused: false }">
                        <label for="price_usd" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-tag text-gray-400 mr-1"></i>Precio de Venta USD *
                        </label>
                        <div class="relative" :class="{ 'ring-2 ring-primary rounded-lg': focused }">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-medium">$</span>
                            <input type="number" 
                                   name="price_usd" 
                                   id="price_usd" 
                                   x-model="salePriceUsd"
                                   @focus="focused = true" 
                                   @blur="focused = false; calculateProfit()"
                                   value="{{ old('price_usd') }}" 
                                   required
                                   step="0.01" 
                                   min="0"
                                   class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                                   placeholder="0.00">
                        </div>
                        @error('price_usd')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Cálculo de Ganancias en Tiempo Real -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Ganancia en Bs -->
                    <div class="bg-white border rounded-lg p-4" 
                         :class="profitBs >= 0 ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-700">Margen de Ganancia Bs</p>
                                <p class="text-2xl font-bold" 
                                   :class="profitBs >= 0 ? 'text-green-600' : 'text-red-600'"
                                   x-text="'Bs. ' + formatNumber(profitBs)"></p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Porcentaje</p>
                                <p class="text-lg font-semibold" 
                                   :class="profitPercentage >= 0 ? 'text-green-600' : 'text-red-600'"
                                   x-text="formatNumber(profitPercentage) + '%'"></p>
                            </div>
                        </div>
                        <!-- Indicador visual -->
                        <div class="mt-2 bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all duration-300"
                                 :class="profitPercentage >= 30 ? 'bg-green-500' : profitPercentage >= 10 ? 'bg-yellow-500' : 'bg-red-500'"
                                 :style="'width: ' + Math.min(Math.abs(profitPercentage), 100) + '%'"></div>
                        </div>
                    </div>

                    <!-- Ganancia en USD -->
                    <div class="bg-white border rounded-lg p-4"
                         :class="profitUsd >= 0 ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-700">Margen de Ganancia USD</p>
                                <p class="text-2xl font-bold" 
                                   :class="profitUsd >= 0 ? 'text-green-600' : 'text-red-600'"
                                   x-text="'$ ' + formatNumber(profitUsd)"></p>
                            </div>
                            <div>
                                <i class="fas text-3xl" 
                                   :class="profitUsd >= 0 ? 'fa-arrow-up text-green-500' : 'fa-arrow-down text-red-500'"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inputs ocultos para los valores calculados -->
                <input type="hidden" name="profit_margin_bs" x-model="profitBs">
                <input type="hidden" name="profit_margin_usd" x-model="profitUsd">
                <input type="hidden" name="profit_percentage" x-model="profitPercentage">
            </div>

            <!-- Sección: Inventario -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">
                    <i class="fas fa-boxes mr-2 text-purple-600"></i>Control de Inventario
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Stock -->
                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stock Inicial *</label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}" required
                               min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                        @error('stock')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stock Mínimo -->
                    <div>
                        <label for="min_stock" class="block text-sm font-medium text-gray-700 mb-1">Stock Mínimo *</label>
                        <input type="number" name="min_stock" id="min_stock" value="{{ old('min_stock', 10) }}" required
                               min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                        @error('min_stock')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- IVA -->
                    <div>
                        <label for="iva_percentage" class="block text-sm font-medium text-gray-700 mb-1">IVA (%) *</label>
                        <div class="relative">
                            <input type="number" name="iva_percentage" id="iva_percentage" value="{{ old('iva_percentage', 16) }}" required
                                   step="0.01" min="0" max="100"
                                   class="w-full pr-10 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500">%</span>
                        </div>
                        @error('iva_percentage')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Sección: Imagen -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">
                    <i class="fas fa-image mr-2 text-blue-600"></i>Imagen del Producto
                </h3>
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Imagen</label>
                    <input type="file" name="image" id="image" accept="image/*"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    <p class="text-xs text-gray-500 mt-1">Formatos permitidos: JPG, PNG. Tamaño máximo: 2MB</p>
                    @error('image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Botones -->
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('products.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i> Guardar Producto
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal para Categoría Rápida -->
@include('products.partials.quick-category-modal')

<script>
function productForm() {
    return {
        purchasePriceBs: {{ old('purchase_price_bs', 0) }},
        purchasePriceUsd: {{ old('purchase_price_usd', 0) }},
        salePriceBs: {{ old('price_bs', 0) }},
        salePriceUsd: {{ old('price_usd', 0) }},
        
        get profitBs() {
            return this.salePriceBs - this.purchasePriceBs;
        },
        
        get profitUsd() {
            return this.salePriceUsd - this.purchasePriceUsd;
        },
        
        get profitPercentage() {
            if (this.purchasePriceBs > 0) {
                return ((this.salePriceBs - this.purchasePriceBs) / this.purchasePriceBs) * 100;
            }
            return 0;
        },
        
        calculateProfit() {
            // Los getters se calculan automáticamente
        },
        
        formatNumber(number) {
            return new Intl.NumberFormat('es-VE', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(number);
        }
    }
}
</script>
@endsection