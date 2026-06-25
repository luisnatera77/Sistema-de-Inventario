@extends('layouts.app')

@section('title', 'Cliente: ' . $client->name)

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('clients.index') }}" class="text-primary hover:text-blue-700">
            <i class="fas fa-arrow-left mr-2"></i> Volver a Clientes
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Información del Cliente -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-primary rounded-full mb-4">
                        <i class="fas fa-user text-3xl text-white"></i>
                    </div>
                    <h2 class="text-xl font-bold">{{ $client->name }}</h2>
                    <p class="text-gray-500">{{ $client->identification }}</p>
                </div>

                <div class="space-y-4">
                    @if($client->email)
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-envelope w-6"></i>
                        <span>{{ $client->email }}</span>
                    </div>
                    @endif
                    
                    @if($client->phone)
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-phone w-6"></i>
                        <span>{{ $client->phone }}</span>
                    </div>
                    @endif
                    
                    @if($client->address)
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-map-marker-alt w-6"></i>
                        <span>{{ $client->address }}</span>
                    </div>
                    @endif

                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-calendar w-6"></i>
                        <span>Cliente desde: {{ $client->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t">
                    <button onclick="editClient({{ $client->id }})"
                            class="w-full px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-edit mr-2"></i> Editar Cliente
                    </button>
                </div>
            </div>
        </div>

        <!-- Historial de Compras -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold">Últimas Compras</h3>
                </div>
                
                @if($sales->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Bs</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total $</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($sales as $sale)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    {{ $sale->invoice_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $sale->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium">
                                    Bs. {{ number_format($sale->total_bs, 2) }}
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <i class="fas fa-shopping-cart text-4xl mb-2"></i>
                    <p>No hay compras registradas</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection