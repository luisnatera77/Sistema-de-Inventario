@extends('layouts.app')

@section('title', 'Editar Producto - ' . $product->name)

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8" x-data="productForm()">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('products.index') }}" class="text-primary hover:text-blue-700 transition">
            <i class="fas fa-arrow-left mr-2"></i> Volver a Productos
        </a>
        <div class="flex items-center space-x-3">
            <a href="{{ route('categories.index') }}" class="text-sm text-gray-500 hover:text-primary transition">
                <i class="fas fa-cog mr-1"></i> Gestionar Categorías
            </a>
            <span class="px-3 py-1 text-xs rounded-full {{ $product->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                {{ $product->active ? 'Activo' : 'Inactivo' }}
            </span>
        </div>
    </div>

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
    @endif

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Editar Producto</h2>
                    <p class="text-sm text-gray-500 mt-1">{{ $product->name }} - Código: {{ $product->code }}</p>
                </div>
                <!-- INDICADOR DE TASA -->
                <div class="bg-white rounded-lg px-4 py-2 shadow-sm border border-blue-200">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-exchange-alt text-blue-600"></i>
                        <div>
                            <p class="text-xs text-gray-500">Tasa del día</p>
                            <p class="text-lg font-bold text-blue-600">
                                Bs. {{ number_format($exchangeRate, 2) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            
            <!-- Sección: Información Básica -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">
                    <i class="fas fa-info-circle mr-2 text-primary"></i>Información Básica
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Código -->
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Código *</label>
                        <input type="text" name="code" id="code" 
                               value="{{ old('code', $product->code) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                               placeholder="PROD-001">
                        @error('code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Nombre -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                        <input type="text" name="name" id="name" 
                               value="{{ old('name', $product->name) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                               placeholder="Nombre del producto">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Categoría -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                        <div class="flex space-x-2">
                            <select name="category_id" id="category_id" required
                                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                                <option value="">Seleccionar categoría</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" onclick="openQuickCategoryModal()"
                                    class="px-3 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        @error('category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                                  placeholder="Descripción del producto">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Sección: Precios con Cálculo Automático -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">
                    <i class="fas fa-calculator mr-2 text-green-600"></i>Precios y Cálculo Automático
                </h3>

                <!-- Aviso de cálculo automático -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-600 mt-1 mr-3 text-xl"></i>
                        <div>
                            <p class="font-semibold text-blue-900 mb-1">Cálculo Automático</p>
                            <p class="text-sm text-blue-700">
                                Ingrese el precio en <strong>Bolívares</strong> o <strong>Dólares</strong> y el sistema calculará 
                                automáticamente la otra moneda usando la tasa del día: 
                                <strong>Bs. {{ number_format($exchangeRate, 2) }} / $</strong>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- PRECIOS DE COMPRA -->
                <div class="mb-6">
                    <h4 class="text-md font-semibold text-gray-700 mb-3">
                        <i class="fas fa-shopping-cart mr-2 text-orange-500"></i>Precios de Compra
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Compra Bs -->
                        <div class="bg-white border-2 border-gray-200 rounded-lg p-4">
                            <label for="purchase_price_bs" class="block text-sm font-medium text-gray-700 mb-1">
                                Compra Bs
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-bold">Bs.</span>
                                <input type="number" 
                                       name="purchase_price_bs" 
                                       id="purchase_price_bs" 
                                       x-model="purchasePriceBs"
                                       @input="calculateBsToUsd('purchase')"
                                       value="{{ old('purchase_price_bs', $product->purchase_price_bs) }}"
                                       step="0.01" min="0"
                                       class="pl-14 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-lg"
                                       placeholder="0.00">
                            </div>
                        </div>

                        <!-- Compra USD -->
                        <div class="bg-white border-2 border-gray-200 rounded-lg p-4">
                            <label for="purchase_price_usd" class="block text-sm font-medium text-gray-700 mb-1">
                                Compra USD
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-bold">$</span>
                                <input type="number" 
                                       name="purchase_price_usd" 
                                       id="purchase_price_usd" 
                                       x-model="purchasePriceUsd"
                                       @input="calculateUsdToBs('purchase')"
                                       value="{{ old('purchase_price_usd', $product->purchase_price_usd) }}"
                                       step="0.01" min="0"
                                       class="pl-12 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-lg"
                                       placeholder="0.00">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Equivalencia -->
                    <div class="text-center mt-2 text-xs text-gray-500">
                        <i class="fas fa-exchange-alt mx-2"></i>
                        Bs. 1 = $ {{ number_format(1 / $exchangeRate, 4) }} | 
                        $ 1 = Bs. {{ number_format($exchangeRate, 2) }}
                    </div>
                </div>

                <!-- PRECIOS DE VENTA -->
                <div class="mb-6">
                    <h4 class="text-md font-semibold text-gray-700 mb-3">
                        <i class="fas fa-tag mr-2 text-green-500"></i>Precios de Venta
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Venta Bs -->
                        <div class="bg-white border-2 border-green-300 rounded-lg p-4">
                            <label for="price_bs" class="block text-sm font-medium text-gray-700 mb-1">
                                Venta Bs *
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-bold">Bs.</span>
                                <input type="number" 
                                       name="price_bs" 
                                       id="price_bs" 
                                       x-model="salePriceBs"
                                       @input="calculateBsToUsd('sale')"
                                       value="{{ old('price_bs', $product->price_bs) }}" required
                                       step="0.01" min="0"
                                       class="pl-14 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-lg font-bold"
                                       placeholder="0.00">
                            </div>
                        </div>

                        <!-- Venta USD -->
                        <div class="bg-white border-2 border-green-300 rounded-lg p-4">
                            <label for="price_usd" class="block text-sm font-medium text-gray-700 mb-1">
                                Venta USD *
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-bold">$</span>
                                <input type="number" 
                                       name="price_usd" 
                                       id="price_usd" 
                                       x-model="salePriceUsd"
                                       @input="calculateUsdToBs('sale')"
                                       value="{{ old('price_usd', $product->price_usd) }}" required
                                       step="0.01" min="0"
                                       class="pl-12 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-lg font-bold"
                                       placeholder="0.00">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- GANANCIA EN TIEMPO REAL -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div class="rounded-lg p-4" :class="profitBs >= 0 ? 'bg-green-50 border border-green-300' : 'bg-red-50 border border-red-300'">
                        <p class="text-sm font-medium" :class="profitBs >= 0 ? 'text-green-700' : 'text-red-700'">
                            <i class="fas" :class="profitBs >= 0 ? 'fa-chart-line' : 'fa-chart-down'"></i>
                            Margen Bs
                        </p>
                        <p class="text-2xl font-bold mt-1" :class="profitBs >= 0 ? 'text-green-600' : 'text-red-600'">
                            Bs. <span x-text="formatNumber(profitBs)"></span>
                        </p>
                        <p class="text-sm mt-1" :class="profitBs >= 0 ? 'text-green-600' : 'text-red-600'">
                            <span x-text="profitPercentage >= 0 ? '+' : ''"></span><span x-text="formatNumber(profitPercentage)"></span>%
                        </p>
                        <div class="mt-2 bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all duration-300"
                                 :class="profitPercentage >= 30 ? 'bg-green-500' : profitPercentage >= 10 ? 'bg-yellow-500' : 'bg-red-500'"
                                 :style="'width: ' + Math.min(Math.abs(profitPercentage), 100) + '%'"></div>
                        </div>
                    </div>

                    <div class="rounded-lg p-4" :class="profitUsd >= 0 ? 'bg-green-50 border border-green-300' : 'bg-red-50 border border-red-300'">
                        <p class="text-sm font-medium" :class="profitUsd >= 0 ? 'text-green-700' : 'text-red-700'">
                            <i class="fas" :class="profitUsd >= 0 ? 'fa-chart-line' : 'fa-chart-down'"></i>
                            Margen USD
                        </p>
                        <p class="text-2xl font-bold mt-1" :class="profitUsd >= 0 ? 'text-green-600' : 'text-red-600'">
                            $ <span x-text="formatNumber(profitUsd)"></span>
                        </p>
                        <div class="mt-4 text-center">
                            <i class="fas text-4xl" :class="profitUsd >= 0 ? 'fa-arrow-up text-green-500' : 'fa-arrow-down text-red-500'"></i>
                        </div>
                    </div>
                </div>

                <!-- Campos ocultos -->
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
                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stock Actual *</label>
                        <input type="number" name="stock" id="stock" 
                               value="{{ old('stock', $product->stock) }}" required min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    </div>
                    <div>
                        <label for="min_stock" class="block text-sm font-medium text-gray-700 mb-1">Stock Mínimo *</label>
                        <input type="number" name="min_stock" id="min_stock" 
                               value="{{ old('min_stock', $product->min_stock) }}" required min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    </div>
                    <div>
                        <label for="iva_percentage" class="block text-sm font-medium text-gray-700 mb-1">IVA (%) *</label>
                        <div class="relative">
                            <input type="number" name="iva_percentage" id="iva_percentage" 
                                   value="{{ old('iva_percentage', $product->iva_percentage) }}" required
                                   step="0.01" min="0" max="100"
                                   class="w-full pr-10 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500">%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Imagen Actual -->
            @if($product->image)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">
                    <i class="fas fa-image mr-2 text-blue-600"></i>Imagen Actual
                </h3>
                <div class="flex items-center space-x-4">
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                         class="h-24 w-24 object-cover rounded-lg border">
                    <div>
                        <p class="text-sm text-gray-500">Imagen actual del producto</p>
                        <p class="text-xs text-gray-400">Se reemplazará si sube una nueva</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Nueva Imagen -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">
                    <i class="fas fa-upload mr-2 text-blue-600"></i>Cambiar Imagen
                </h3>
                <input type="file" name="image" id="image" accept="image/*"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                <p class="text-xs text-gray-500 mt-1">Formatos: JPG, PNG. Máximo: 2MB. Dejar vacío para mantener la actual.</p>
            </div>

            <!-- Botones -->
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('products.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-primary text-white rounded-lg hover:bg-blue-700 transition font-medium">
                    <i class="fas fa-save mr-2"></i> Actualizar Producto
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Categoría Rápida -->
@include('products.partials.quick-category-modal')

<script>
function productForm() {
    return {
        // Tasa desde la base de datos
        exchangeRate: {{ $exchangeRate }},
        
        // Valores iniciales del producto
        purchasePriceBs: {{ old('purchase_price_bs', $product->purchase_price_bs) }},
        purchasePriceUsd: {{ old('purchase_price_usd', $product->purchase_price_usd) }},
        salePriceBs: {{ old('price_bs', $product->price_bs) }},
        salePriceUsd: {{ old('price_usd', $product->price_usd) }},

        // Calcular USD desde Bs
        calculateBsToUsd(type) {
            if (type === 'purchase') {
                if (this.purchasePriceBs > 0 && this.exchangeRate > 0) {
                    this.purchasePriceUsd = parseFloat((this.purchasePriceBs / this.exchangeRate).toFixed(2));
                } else {
                    this.purchasePriceUsd = 0;
                }
            } else if (type === 'sale') {
                if (this.salePriceBs > 0 && this.exchangeRate > 0) {
                    this.salePriceUsd = parseFloat((this.salePriceBs / this.exchangeRate).toFixed(2));
                } else {
                    this.salePriceUsd = 0;
                }
            }
        },

        // Calcular Bs desde USD
        calculateUsdToBs(type) {
            if (type === 'purchase') {
                if (this.purchasePriceUsd > 0 && this.exchangeRate > 0) {
                    this.purchasePriceBs = parseFloat((this.purchasePriceUsd * this.exchangeRate).toFixed(2));
                } else {
                    this.purchasePriceBs = 0;
                }
            } else if (type === 'sale') {
                if (this.salePriceUsd > 0 && this.exchangeRate > 0) {
                    this.salePriceBs = parseFloat((this.salePriceUsd * this.exchangeRate).toFixed(2));
                } else {
                    this.salePriceBs = 0;
                }
            }
        },

        // Getters de ganancias
        get profitBs() {
            return parseFloat((this.salePriceBs - this.purchasePriceBs).toFixed(2));
        },

        get profitUsd() {
            return parseFloat((this.salePriceUsd - this.purchasePriceUsd).toFixed(2));
        },

        get profitPercentage() {
            if (this.purchasePriceBs > 0) {
                return parseFloat(((this.salePriceBs - this.purchasePriceBs) / this.purchasePriceBs * 100).toFixed(2));
            }
            return 0;
        },

        // Formatear números
        formatNumber(number) {
            if (isNaN(number) || number === null || number === undefined) return '0.00';
            return new Intl.NumberFormat('es-VE', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(number);
        }
    }
}
</script>
@endsection