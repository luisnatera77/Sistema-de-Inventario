@extends('layouts.app')

@section('title', 'Factura ' . $sale->invoice_number)

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <a href="javascript:history.back()" class="text-primary hover:text-blue-700">
            <i class="fas fa-arrow-left mr-2"></i> Volver
        </a>
        
        <div class="flex space-x-3">
            <a href="{{ route('sales.invoice.pdf', $sale) }}" 
               class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                <i class="fas fa-file-pdf mr-2"></i> PDF
            </a>
            <button onclick="window.print()" 
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <i class="fas fa-print mr-2"></i> Imprimir
            </button>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-8" id="invoice-print">
        <!-- Encabezado de Factura -->
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">FACTURA</h1>
                <p class="text-lg font-semibold text-primary mt-1">{{ $sale->invoice_number }}</p>
                <p class="text-sm text-gray-500 mt-2">
                    Fecha: {{ $sale->created_at->format('d/m/Y') }}<br>
                    Hora: {{ $sale->created_at->format('H:i') }}
                </p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold text-gray-900">Sistema de Inventario</h2>
                <p class="text-sm text-gray-500">
                    Tasa de Cambio: Bs. {{ number_format($sale->exchange_rate, 2) }}
                </p>
                @if($sale->status === 'cancelled')
                <span class="inline-block mt-2 px-4 py-1 bg-red-100 text-red-800 rounded-full font-bold">
                    ANULADA
                </span>
                @endif
            </div>
        </div>

        <!-- Información del Cliente -->
        <div class="border-t border-b py-4 mb-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Cliente:</p>
                    <p class="font-semibold">{{ $sale->client->name }}</p>
                    <p class="text-sm text-gray-500">ID: {{ $sale->client->identification }}</p>
                    @if($sale->client->phone)
                    <p class="text-sm text-gray-500">Tel: {{ $sale->client->phone }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-sm text-gray-500">Atendido por:</p>
                    <p class="font-semibold">{{ $sale->user->name }}</p>
                    <p class="text-sm text-gray-500">Método de Pago: 
                        @switch($sale->payment_method)
                            @case('cash_bs')
                                Efectivo Bs
                                @break
                            @case('cash_usd')
                                Efectivo $
                                @break
                            @case('transfer_bs')
                                Transferencia Bs
                                @break
                            @case('transfer_usd')
                                Transferencia $
                                @break
                            @case('mixed')
                                Mixto
                                @break
                        @endswitch
                    </p>
                </div>
            </div>
        </div>

        <!-- Detalle de Productos -->
        <table class="w-full mb-6">
            <thead>
                <tr class="border-b-2 border-gray-300">
                    <th class="text-left py-2">Producto</th>
                    <th class="text-center py-2">Cant.</th>
                    <th class="text-right py-2">Precio Bs</th>
                    <th class="text-right py-2">Precio $</th>
                    <th class="text-right py-2">IVA</th>
                    <th class="text-right py-2">Subtotal Bs</th>
                    <th class="text-right py-2">Subtotal $</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->details as $detail)
                <tr class="border-b">
                    <td class="py-3">
                        <p class="font-medium">{{ $detail->product->name }}</p>
                        <p class="text-xs text-gray-500">{{ $detail->product->code }}</p>
                    </td>
                    <td class="text-center py-3">{{ $detail->quantity }}</td>
                    <td class="text-right py-3">{{ number_format($detail->price_bs, 2) }}</td>
                    <td class="text-right py-3">{{ number_format($detail->price_usd, 2) }}</td>
                    <td class="text-right py-3 text-sm">
                        {{ $detail->iva_percentage }}%<br>
                        <span class="text-xs text-gray-500">
                            Bs. {{ number_format($detail->iva_bs, 2) }}<br>
                            $ {{ number_format($detail->iva_usd, 2) }}
                        </span>
                    </td>
                    <td class="text-right py-3 font-medium">{{ number_format($detail->subtotal_bs, 2) }}</td>
                    <td class="text-right py-3">{{ number_format($detail->subtotal_usd, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totales -->
        <div class="border-t-2 border-gray-300 pt-4">
            <div class="flex justify-end">
                <div class="w-64 space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal Bs:</span>
                        <span class="font-medium">Bs. {{ number_format($sale->subtotal_bs, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">IVA Bs:</span>
                        <span class="font-medium">Bs. {{ number_format($sale->iva_bs, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold border-t pt-2">
                        <span>Total Bs:</span>
                        <span class="text-primary">Bs. {{ number_format($sale->total_bs, 2) }}</span>
                    </div>
                    
                    <div class="border-t pt-2 mt-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal $:</span>
                            <span>$ {{ number_format($sale->subtotal_usd, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">IVA $:</span>
                            <span>$ {{ number_format($sale->iva_usd, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t pt-2">
                            <span>Total $:</span>
                            <span class="text-primary">$ {{ number_format($sale->total_usd, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($sale->notes)
        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <p class="text-sm text-gray-600"><strong>Notas:</strong> {{ $sale->notes }}</p>
        </div>
        @endif

        <!-- Pie de Factura -->
        <div class="mt-8 text-center text-sm text-gray-500">
            <p>Gracias por su compra</p>
            <p class="mt-1">Documento generado el {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    @if($sale->status === 'completed')
    <div class="mt-6 text-center">
        <form action="{{ route('sales.cancel', $sale) }}" method="POST" class="inline">
            @csrf
            <button type="submit" 
                    onclick="return confirm('¿Está seguro de anular esta venta?')"
                    class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                <i class="fas fa-ban mr-2"></i> Anular Venta
            </button>
        </form>
    </div>
    @endif
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #invoice-print, #invoice-print * {
        visibility: visible;
    }
    #invoice-print {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
</style>
@endsection