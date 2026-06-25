<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Mostrar detalle de producto con historial de movimientos
     */
    public function show(Product $product, Request $request)
    {
        // Obtener movimientos con filtros
        $movements = InventoryMovement::with(['user', 'sale'])
            ->where('product_id', $product->id)
            ->when($request->type, function ($query, $type) {
                return $query->where('type', $type);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Estadísticas
        $stats = [
            'total_entradas' => $product->inventoryMovements()->entradas()->sum('quantity'),
            'total_salidas' => $product->inventoryMovements()->salidas()->sum('quantity'),
            'total_ajustes' => $product->inventoryMovements()->ajustes()->sum('quantity'),
            'ultimo_movimiento' => $product->inventoryMovements()->latest()->first(),
            'valor_entradas_bs' => $product->inventoryMovements()->entradas()
                ->sum(\DB::raw('quantity * unit_price_bs')),
            'valor_salidas_bs' => $product->inventoryMovements()->salidas()
                ->sum(\DB::raw('quantity * unit_price_bs')),
        ];

        // Ventas relacionadas con este producto
        $salesWithProduct = \App\Models\SaleDetail::with('sale.client', 'sale.user')
            ->where('product_id', $product->id)
            ->latest()
            ->take(10)
            ->get();

        return view('products.show', compact('product', 'movements', 'stats', 'salesWithProduct'));
    }

    /**
     * Registrar entrada de inventario
     */
    public function addStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'unit_price_bs' => 'required|numeric|min:0',
            'unit_price_usd' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $stockBefore = $product->stock;
        $product->increment('stock', $validated['quantity']);

        // Registrar movimiento
        InventoryMovement::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'type' => 'entrada',
            'quantity' => $validated['quantity'],
            'stock_before' => $stockBefore,
            'stock_after' => $stockBefore + $validated['quantity'],
            'unit_price_bs' => $validated['unit_price_bs'],
            'unit_price_usd' => $validated['unit_price_usd'],
            'reference' => 'ENT-' . str_pad($product->id, 4, '0', STR_PAD_LEFT) . '-' . time(),
            'notes' => $validated['notes'],
        ]);

        return back()->with('success', "Se agregaron {$validated['quantity']} unidades al stock.");
    }

    /**
     * Registrar ajuste de inventario
     */
    public function adjustStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'new_stock' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $stockBefore = $product->stock;
        $difference = $validated['new_stock'] - $stockBefore;
        
        $product->update(['stock' => $validated['new_stock']]);

        // Registrar movimiento
        InventoryMovement::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'type' => 'ajuste',
            'quantity' => abs($difference),
            'stock_before' => $stockBefore,
            'stock_after' => $validated['new_stock'],
            'unit_price_bs' => $product->price_bs,
            'unit_price_usd' => $product->price_usd,
            'reference' => 'AJU-' . str_pad($product->id, 4, '0', STR_PAD_LEFT) . '-' . time(),
            'notes' => $validated['notes'] ?? "Ajuste manual de inventario. Stock anterior: {$stockBefore}",
        ]);

        return back()->with('success', "Stock ajustado de {$stockBefore} a {$validated['new_stock']}.");
    }
}