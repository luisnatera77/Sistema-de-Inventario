<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\ExchangeRate;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class POSController extends Controller
{
    public function index()
    {
        // Obtener la tasa actual
        $exchangeRate = ExchangeRate::getCurrentRate();
        
        return view('pos.index', compact('exchangeRate'));
    }

    public function storeSale(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash_bs,cash_usd,transfer_bs,transfer_usd,mixed',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // OBTENER LA TASA DEL DÍA PARA ESTA VENTA
            $exchangeRate = ExchangeRate::getCurrentRate();
            
            // También obtener la tasa específica para hoy
            $todayRate = ExchangeRate::whereDate('date', Carbon::today())
                ->where('active', true)
                ->first();
            
            // Si no hay tasa de hoy, usar la última activa
            if (!$todayRate) {
                $todayRate = ExchangeRate::where('active', true)
                    ->latest('date')
                    ->first();
            }
            
            $rateValue = $todayRate ? $todayRate->rate : $exchangeRate;

            $subtotalBs = 0;
            $subtotalUsd = 0;
            $ivaBs = 0;
            $ivaUsd = 0;
            $totalCostBs = 0;
            $totalCostUsd = 0;
            $totalProfitBs = 0;
            $totalProfitUsd = 0;
            $items = [];

            foreach ($request->items as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $quantity = $itemData['quantity'];
                
                // Verificar stock
                if ($product->stock < $quantity) {
                    throw new \Exception("Stock insuficiente para {$product->name}. Disponible: {$product->stock}");
                }

                // Guardar stock antes de la venta
                $stockBefore = $product->stock;

                // Calcular subtotales
                $itemSubtotalBs = round($product->price_bs * $quantity, 2);
                $itemSubtotalUsd = round($product->price_usd * $quantity, 2);
                
                // Calcular IVA
                $itemIvaBs = round(($itemSubtotalBs * $product->iva_percentage) / 100, 2);
                $itemIvaUsd = round(($itemSubtotalUsd * $product->iva_percentage) / 100, 2);

                // Calcular costos
                $itemCostBs = round($product->purchase_price_bs * $quantity, 2);
                $itemCostUsd = round($product->purchase_price_usd * $quantity, 2);
                
                // Calcular ganancias
                $itemProfitBs = round($itemSubtotalBs - $itemCostBs, 2);
                $itemProfitUsd = round($itemSubtotalUsd - $itemCostUsd, 2);

                // Acumular totales
                $subtotalBs += $itemSubtotalBs;
                $subtotalUsd += $itemSubtotalUsd;
                $ivaBs += $itemIvaBs;
                $ivaUsd += $itemIvaUsd;
                $totalCostBs += $itemCostBs;
                $totalCostUsd += $itemCostUsd;
                $totalProfitBs += $itemProfitBs;
                $totalProfitUsd += $itemProfitUsd;

                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price_bs' => $product->price_bs,
                    'price_usd' => $product->price_usd,
                    'purchase_price_bs' => $product->purchase_price_bs ?? 0,
                    'purchase_price_usd' => $product->purchase_price_usd ?? 0,
                    'iva_percentage' => $product->iva_percentage,
                    'iva_bs' => $itemIvaBs,
                    'iva_usd' => $itemIvaUsd,
                    'subtotal_bs' => $itemSubtotalBs,
                    'subtotal_usd' => $itemSubtotalUsd,
                    'profit_bs' => $itemProfitBs,
                    'profit_usd' => $itemProfitUsd,
                    'stock_before' => $stockBefore,
                ];
            }

            // Redondear totales finales
            $totalBs = round($subtotalBs + $ivaBs, 2);
            $totalUsd = round($subtotalUsd + $ivaUsd, 2);

            // CREAR LA VENTA CON LA TASA DEL MOMENTO
            $sale = Sale::create([
                'client_id' => $request->client_id,
                'user_id' => auth()->id(),
                'subtotal_bs' => $subtotalBs,
                'subtotal_usd' => $subtotalUsd,
                'iva_bs' => $ivaBs,
                'iva_usd' => $ivaUsd,
                'total_bs' => $totalBs,
                'total_usd' => $totalUsd,
                'total_cost_bs' => $totalCostBs,
                'total_cost_usd' => $totalCostUsd,
                'total_profit_bs' => $totalProfitBs,
                'total_profit_usd' => $totalProfitUsd,
                'exchange_rate' => $rateValue, // GUARDAR LA TASA DE ESTA VENTA
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
                'status' => 'completed',
            ]);

            // Crear detalles de la venta y actualizar inventario
            foreach ($items as $item) {
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price_bs' => $item['price_bs'],
                    'price_usd' => $item['price_usd'],
                    'purchase_price_bs' => $item['purchase_price_bs'],
                    'purchase_price_usd' => $item['purchase_price_usd'],
                    'iva_percentage' => $item['iva_percentage'],
                    'iva_bs' => $item['iva_bs'],
                    'iva_usd' => $item['iva_usd'],
                    'subtotal_bs' => $item['subtotal_bs'],
                    'subtotal_usd' => $item['subtotal_usd'],
                    'profit_bs' => $item['profit_bs'],
                    'profit_usd' => $item['profit_usd'],
                ]);

                // Actualizar stock
                $item['product']->decrement('stock', $item['quantity']);

                // REGISTRAR MOVIMIENTO DE INVENTARIO
                if (class_exists('App\Models\InventoryMovement')) {
                    \App\Models\InventoryMovement::create([
                        'product_id' => $item['product']->id,
                        'user_id' => auth()->id(),
                        'sale_id' => $sale->id,
                        'type' => 'salida',
                        'quantity' => $item['quantity'],
                        'stock_before' => $item['stock_before'],
                        'stock_after' => $item['product']->stock,
                        'unit_price_bs' => $item['price_bs'],
                        'unit_price_usd' => $item['price_usd'],
                        'reference' => $sale->invoice_number,
                        'notes' => "Venta: {$sale->invoice_number}",
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'sale_id' => $sale->id,
                'message' => 'Venta registrada exitosamente',
                'redirect' => route('sales.invoice', $sale->id)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Error en venta: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la venta: ' . $e->getMessage()
            ], 422);
        }
    }
}