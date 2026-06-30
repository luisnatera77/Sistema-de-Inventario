@extends('layouts.app')

@section('title', 'Punto de Venta')

@section('content')
<div class="min-h-screen bg-gray-100" x-data="posApp()" x-init="init()">
    <div class="flex h-screen">
        <!-- Panel Izquierdo - Productos y Cliente -->
        <div class="w-3/5 bg-white p-6 overflow-y-auto border-r">
            <!-- Cabecera con Tasa del Día -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg p-4 mb-6 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold">Punto de Venta</h2>
                        <p class="text-blue-100 text-sm">{{ auth()->user()->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-blue-100">Tasa del Día</p>
                        <p class="text-2xl font-bold">Bs. <span x-text="formatPrice(exchangeRate)"></span></p>
                        <p class="text-xs text-blue-200">Por Dólar</p>
                    </div>
                </div>
            </div>

            <!-- Búsqueda de Producto -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-search mr-1"></i> Buscar Producto
                </label>
                <div class="relative">
                    <input type="text" 
                           x-model="searchProduct"
                           @input.debounce.300ms="searchProducts()"
                           placeholder="Buscar por código o nombre del producto..."
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition">
                    <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                </div>
                
                <!-- Resultados de búsqueda -->
                <div x-show="productResults.length > 0" 
                     class="mt-2 bg-white border rounded-lg shadow-lg max-h-60 overflow-y-auto">
                    <template x-for="product in productResults" :key="product.id">
                        <div @click="addToCart(product)"
                             class="p-3 hover:bg-blue-50 cursor-pointer border-b last:border-b-0 transition">
                            <div class="flex justify-between items-center">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900" x-text="product.name"></p>
                                    <p class="text-xs text-gray-500">
                                        <span x-text="product.code"></span>
                                        <span class="mx-2">|</span>
                                        <span class="font-medium">Stock: </span>
                                        <span x-text="product.stock"></span>
                                    </p>
                                </div>
                                <div class="text-right ml-4">
                                    <p class="font-bold text-primary" x-text="'Bs. ' + formatPrice(product.price_bs)"></p>
                                    <p class="text-sm text-gray-500" x-text="'$ ' + formatPrice(product.price_usd)"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Sección de Cliente -->
            <div class="mb-6 bg-gray-50 rounded-lg p-4 border">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-lg font-semibold text-gray-900">
                        <i class="fas fa-user mr-2 text-primary"></i>Cliente
                    </h3>
                    <button @click="showNewClientForm = !showNewClientForm"
                            class="text-sm text-primary hover:text-blue-700 font-medium">
                        <i class="fas fa-plus-circle mr-1"></i> 
                        <span x-text="showNewClientForm ? 'Buscar existente' : 'Nuevo cliente'"></span>
                    </button>
                </div>

                <!-- Búsqueda de Cliente Existente -->
                <div x-show="!showNewClientForm">
                    <div class="relative">
                        <input type="text" 
                               x-model="searchClient"
                               @input.debounce.300ms="searchClients()"
                               placeholder="Buscar por nombre o identificación..."
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    
                    <!-- Resultados de búsqueda de clientes -->
                    <div x-show="clientResults.length > 0 && !selectedClient" 
                         class="mt-2 bg-white border rounded-lg shadow-lg max-h-40 overflow-y-auto">
                        <template x-for="client in clientResults" :key="client.id">
                            <div @click="selectClient(client)"
                                 class="p-3 hover:bg-blue-50 cursor-pointer border-b last:border-b-0 transition">
                                <p class="font-medium text-gray-900" x-text="client.name"></p>
                                <p class="text-xs text-gray-500">
                                    <span x-text="'ID: ' + client.identification"></span>
                                    <span x-show="client.phone" x-text="' | Tel: ' + client.phone"></span>
                                </p>
                            </div>
                        </template>
                    </div>

                    <!-- Cliente seleccionado -->
                    <div x-show="selectedClient && !showNewClientForm" 
                         class="mt-2 p-3 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium text-green-900" x-text="selectedClient ? selectedClient.name : ''"></p>
                                <p class="text-sm text-green-700" x-text="selectedClient ? 'ID: ' + selectedClient.identification : ''"></p>
                            </div>
                            <button @click="selectedClient = null" 
                                    class="text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-50">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Formulario de Nuevo Cliente -->
                <div x-show="showNewClientForm" class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Identificación *</label>
                        <input type="text" x-model="newClient.identification" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                               placeholder="V-12345678">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Nombre Completo *</label>
                        <input type="text" x-model="newClient.name"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                               placeholder="Nombre del cliente">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Teléfono</label>
                            <input type="text" x-model="newClient.phone"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                                   placeholder="0412-1234567">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" x-model="newClient.email"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                                   placeholder="correo@email.com">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Dirección</label>
                        <textarea x-model="newClient.address" rows="1"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                                  placeholder="Dirección"></textarea>
                    </div>
                    <button @click="registerNewClient()"
                            class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-medium">
                        <i class="fas fa-save mr-2"></i> Registrar Cliente
                    </button>
                    <p x-show="newClientError" x-text="newClientError" class="text-red-500 text-xs"></p>
                </div>
            </div>

            <!-- Método de Pago -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-credit-card mr-1"></i> Método de Pago
                </label>
                <div class="grid grid-cols-2 gap-2">
                    <button @click="paymentMethod = 'cash_bs'"
                            :class="paymentMethod === 'cash_bs' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-4 py-2 rounded-lg transition text-sm font-medium">
                        <i class="fas fa-money-bill-wave mr-1"></i> Efectivo Bs
                    </button>
                    <button @click="paymentMethod = 'cash_usd'"
                            :class="paymentMethod === 'cash_usd' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-4 py-2 rounded-lg transition text-sm font-medium">
                        <i class="fas fa-dollar-sign mr-1"></i> Efectivo $
                    </button>
                    <button @click="paymentMethod = 'transfer_bs'"
                            :class="paymentMethod === 'transfer_bs' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-4 py-2 rounded-lg transition text-sm font-medium">
                        <i class="fas fa-university mr-1"></i> Transf. Bs
                    </button>
                    <button @click="paymentMethod = 'transfer_usd'"
                            :class="paymentMethod === 'transfer_usd' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-4 py-2 rounded-lg transition text-sm font-medium">
                        <i class="fas fa-exchange-alt mr-1"></i> Transf. $
                    </button>
                </div>
            </div>

            <!-- Notas -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-sticky-note mr-1"></i> Notas
                </label>
                <textarea x-model="notes" rows="2"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary"
                          placeholder="Notas adicionales de la venta..."></textarea>
            </div>
        </div>

        <!-- Panel Derecho - Carrito -->
        <div class="w-2/5 bg-gray-50 p-6 overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-shopping-cart mr-2 text-primary"></i>Carrito
                </h2>
                <button @click="clearCart()" 
                        x-show="cart.length > 0"
                        class="text-sm text-red-600 hover:text-red-800">
                    <i class="fas fa-trash mr-1"></i> Vaciar
                </button>
            </div>
            
            <!-- Items del carrito -->
            <div class="space-y-3 mb-6">
                <template x-for="(item, index) in cart" :key="index">
                    <div class="bg-white p-4 rounded-lg shadow-sm border">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900" x-text="item.name"></p>
                                <p class="text-xs text-gray-500" x-text="item.code"></p>
                            </div>
                            <button @click="removeFromCart(index)" 
                                    class="text-red-500 hover:text-red-700 ml-2">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <button @click="updateQuantity(index, -1)" 
                                        class="w-8 h-8 bg-gray-200 rounded-full hover:bg-gray-300 flex items-center justify-center font-bold">
                                    -
                                </button>
                                <input type="number" 
                                       x-model="item.quantity" 
                                       @input="validateQuantity(index)"
                                       class="w-16 text-center border rounded-lg py-1"
                                       min="1">
                                <button @click="updateQuantity(index, 1)" 
                                        class="w-8 h-8 bg-gray-200 rounded-full hover:bg-gray-300 flex items-center justify-center font-bold">
                                    +
                                </button>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-primary" x-text="'Bs. ' + formatPrice(item.price_bs * item.quantity)"></p>
                                <p class="text-sm text-gray-500" x-text="'$ ' + formatPrice(item.price_usd * item.quantity)"></p>
                            </div>
                        </div>
                        
                        <div class="mt-2 text-xs text-gray-500 flex justify-between">
                            <span x-text="'IVA ' + item.iva_percentage + '%'"></span>
                            <span x-text="'Bs. ' + formatPrice((item.price_bs * item.quantity * item.iva_percentage) / 100)"></span>
                        </div>
                    </div>
                </template>
                
                <div x-show="cart.length === 0" class="text-center text-gray-400 py-12">
                    <i class="fas fa-shopping-cart text-6xl mb-4"></i>
                    <p class="text-lg">Carrito vacío</p>
                    <p class="text-sm">Busque productos para agregar</p>
                </div>
            </div>

            <!-- Totales -->
            <div x-show="cart.length > 0" class="bg-white rounded-lg shadow p-4 border">
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal:</span>
                        <div class="text-right">
                            <span class="font-medium" x-text="'Bs. ' + formatPrice(subtotalBs)"></span>
                            <br>
                            <span class="text-xs text-gray-500" x-text="'$ ' + formatPrice(subtotalUsd)"></span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">IVA:</span>
                        <div class="text-right">
                            <span class="font-medium" x-text="'Bs. ' + formatPrice(ivaBs)"></span>
                            <br>
                            <span class="text-xs text-gray-500" x-text="'$ ' + formatPrice(ivaUsd)"></span>
                        </div>
                    </div>
                    
                    <hr class="border-gray-300">
                    
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total:</span>
                        <div class="text-right">
                            <span class="text-primary" x-text="'Bs. ' + formatPrice(totalBs)"></span>
                            <br>
                            <span class="text-sm text-gray-500" x-text="'$ ' + formatPrice(totalUsd)"></span>
                        </div>
                    </div>

                    <!-- Equivalencia según tasa -->
                    <div class="bg-blue-50 rounded p-2 text-xs">
                        <p class="text-blue-800">
                            <i class="fas fa-info-circle mr-1"></i>
                            Equivalencia a tasa del día:
                        </p>
                        <p class="text-blue-600 font-medium mt-1">
                            $ <span x-text="formatPrice(totalUsd)"></span> = Bs. <span x-text="formatPrice(totalUsd * exchangeRate)"></span>
                        </p>
                    </div>
                </div>

                <button @click="processSale()" 
                        :disabled="!canProcessSale || processing"
                        class="w-full py-3 bg-primary text-white rounded-lg font-bold hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition">
                    <span x-show="!processing">
                        <i class="fas fa-check mr-2"></i> Procesar Venta
                    </span>
                    <span x-show="processing">
                        <i class="fas fa-spinner fa-spin mr-2"></i> Procesando...
                    </span>
                </button>
                
                <p x-show="!canProcessSale && cart.length > 0" class="text-red-500 text-xs mt-2 text-center">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Seleccione o registre un cliente para continuar
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function posApp() {
    return {
        // Datos del POS
        searchProduct: '',
        productResults: [],
        searchClient: '',
        clientResults: [],
        selectedClient: null,
        showNewClientForm: false,
        newClient: {
            identification: '',
            name: '',
            phone: '',
            email: '',
            address: ''
        },
        newClientError: '',
        cart: [],
        paymentMethod: 'cash_bs',
        notes: '',
        processing: false,
        exchangeRate: {{ $exchangeRate ?? 1 }},
          // Calcular equivalente en Bs según tasa guardada
        get equivalentBs() {
            return this.totalUsd * this.exchangeRate;
        },
        

        // Inicialización
        init() {
            console.log('POS iniciado con tasa:', this.exchangeRate);
        },

        // Cliente seleccionado
        get hasClient() {
            return this.selectedClient !== null;
        },

        // Cálculos del carrito
        get subtotalBs() {
            return this.cart.reduce((sum, item) => {
                return sum + (parseFloat(item.price_bs) * parseInt(item.quantity));
            }, 0);
        },

        get subtotalUsd() {
            return this.cart.reduce((sum, item) => {
                return sum + (parseFloat(item.price_usd) * parseInt(item.quantity));
            }, 0);
        },

        get ivaBs() {
            return this.cart.reduce((sum, item) => {
                const subtotal = parseFloat(item.price_bs) * parseInt(item.quantity);
                return sum + (subtotal * parseFloat(item.iva_percentage) / 100);
            }, 0);
        },

        get ivaUsd() {
            return this.cart.reduce((sum, item) => {
                const subtotal = parseFloat(item.price_usd) * parseInt(item.quantity);
                return sum + (subtotal * parseFloat(item.iva_percentage) / 100);
            }, 0);
        },

        get totalBs() {
            return this.subtotalBs + this.ivaBs;
        },

        get totalUsd() {
            return this.subtotalUsd + this.ivaUsd;
        },

        get canProcessSale() {
            return this.cart.length > 0 && this.hasClient && !this.processing;
        },

        // Buscar productos
        async searchProducts() {
            if (this.searchProduct.length < 2) {
                this.productResults = [];
                return;
            }
            
            try {
                 const baseUrl = window.location.origin;
        const url = baseUrl + '/api/products/search?q=' + encodeURIComponent(this.searchProduct);
                const response = await fetch(url);
                if (response.ok) {
                    this.productResults = await response.json();
                }
            } catch (error) {
                console.error('Error buscando productos:', error);
            }
        },

        // Buscar clientes
        async searchClients() {
            if (this.searchClient.length < 2) {
                this.clientResults = [];
                return;
            }
            
            try {
                const response = await fetch(`/api/clients/search?q=${encodeURIComponent(this.searchClient)}`);
                if (response.ok) {
                    this.clientResults = await response.json();
                }
            } catch (error) {
                console.error('Error buscando clientes:', error);
            }
        },

        // Seleccionar cliente existente
        selectClient(client) {
            this.selectedClient = client;
            this.searchClient = '';
            this.clientResults = [];
        },

        // Registrar nuevo cliente
       // REGISTRAR NUEVO CLIENTE
async registerNewClient() {
    if (!this.newClient.identification || this.newClient.identification.trim() === '') {
        this.newClientError = 'La identificación es requerida';
        return;
    }
    if (!this.newClient.name || this.newClient.name.trim() === '') {
        this.newClientError = 'El nombre es requerido';
        return;
    }

    this.newClientError = '';
    this.registering = true;

    try {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Usar la ruta que existe
        const url = '{{ url("/clients") }}';
        
        console.log('Registrando cliente en:', url);
        
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                identification: this.newClient.identification.trim(),
                name: this.newClient.name.trim(),
                phone: this.newClient.phone.trim(),
                email: this.newClient.email.trim(),
                address: this.newClient.address.trim()
            })
        });

        console.log('Status:', response.status);
        console.log('Content-Type:', response.headers.get('content-type'));
        
        const data = await response.json();
        console.log('Respuesta:', data);

        if (response.ok && data.success) {
            this.selectedClient = data.client;
            this.showNewClientForm = false;
            this.newClient = { 
                identification: '', 
                name: '', 
                phone: '', 
                email: '', 
                address: '' 
            };
            alert('✅ Cliente registrado: ' + data.client.name);
        } else {
            if (data.errors) {
                const errors = [];
                for (let field in data.errors) {
                    errors.push(data.errors[field].join(', '));
                }
                this.newClientError = errors.join(' | ');
            } else {
                this.newClientError = data.message || 'Error al registrar el cliente';
            }
        }
    } catch (error) {
        console.error('Error registrando cliente:', error);
        this.newClientError = 'Error de conexión';
    } finally {
        this.registering = false;
    }
},
        // Agregar producto al carrito
        addToCart(product) {
            if (product.stock <= 0) {
                alert('Producto sin stock disponible');
                return;
            }

            const existingItem = this.cart.find(item => item.id === product.id);
            
            if (existingItem) {
                if (existingItem.quantity < product.stock) {
                    existingItem.quantity++;
                } else {
                    alert('Stock máximo alcanzado: ' + product.stock);
                }
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    code: product.code,
                    price_bs: parseFloat(product.price_bs),
                    price_usd: parseFloat(product.price_usd),
                    iva_percentage: parseFloat(product.iva_percentage),
                    quantity: 1,
                    max_stock: parseInt(product.stock)
                });
            }
            
            this.searchProduct = '';
            this.productResults = [];
        },

        // Remover producto del carrito
        removeFromCart(index) {
            this.cart.splice(index, 1);
        },

        // Actualizar cantidad
        updateQuantity(index, change) {
            const item = this.cart[index];
            const newQuantity = parseInt(item.quantity) + change;
            
            if (newQuantity >= 1 && newQuantity <= item.max_stock) {
                item.quantity = newQuantity;
            } else if (newQuantity > item.max_stock) {
                alert('Stock máximo disponible: ' + item.max_stock);
            }
        },

        // Validar cantidad
        validateQuantity(index) {
            const item = this.cart[index];
            if (parseInt(item.quantity) > item.max_stock) {
                item.quantity = item.max_stock;
                alert('Stock máximo disponible: ' + item.max_stock);
            }
            if (parseInt(item.quantity) < 1) {
                item.quantity = 1;
            }
        },

        // Vaciar carrito
        clearCart() {
            if (confirm('¿Está seguro de vaciar el carrito?')) {
                this.cart = [];
            }
        },

        // Procesar venta
        async processSale() {
            if (!this.hasClient) {
                alert('Seleccione o registre un cliente primero');
                return;
            }

            if (this.cart.length === 0) {
                alert('Agregue productos al carrito');
                return;
            }

            this.processing = true;

            const saleData = {
                client_id: this.selectedClient.id,
                items: this.cart.map(item => ({
                    product_id: item.id,
                    quantity: parseInt(item.quantity)
                })),
                payment_method: this.paymentMethod,
                notes: this.notes
            };

            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                const response = await fetch('/pos', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify(saleData)
                });

                const result = await response.json();

                if (result.success) {
                    window.location.href = result.redirect;
                } else {
                    alert('Error: ' + result.message);
                    this.processing = false;
                }
            } catch (error) {
                console.error('Error procesando venta:', error);
                alert('Error al procesar la venta. Intente nuevamente.');
                this.processing = false;
            }
        },

        // Formatear precios
        formatPrice(price) {
            if (!price) return '0.00';
            return new Intl.NumberFormat('es-VE', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(price);
        }
    }
}
</script>
@endpush
@endsection