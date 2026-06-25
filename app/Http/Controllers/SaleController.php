<?php
// app/Http/Controllers/SaleController.php
namespace App\Http\Controllers;

use App\Models\Sale;

class SaleController extends Controller
{
    public function invoice($id)
    {
        $sale = Sale::with(['client', 'user', 'details.product'])->findOrFail($id);
        return view('sales.invoice', compact('sale'));
    }

    public function invoicePdf($id)
    {
        $sale = Sale::with(['client', 'user', 'details.product'])->findOrFail($id);
        $pdf = \PDF::loadView('sales.invoice-pdf', compact('sale'));
        return $pdf->download("factura-{$sale->invoice_number}.pdf");
    }

    public function cancel($id)
    {
        $sale = Sale::findOrFail($id);
        
        if ($sale->status === 'cancelled') {
            return back()->with('error', 'La venta ya está cancelada.');
        }

        foreach ($sale->details as $detail) {
            $detail->product->increment('stock', $detail->quantity);
        }

        $sale->update(['status' => 'cancelled']);

        return back()->with('success', 'Venta cancelada exitosamente.');
    }
}