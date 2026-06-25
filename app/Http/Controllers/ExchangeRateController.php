<?php

namespace App\Http\Controllers;

use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExchangeRateController extends Controller
{
    /**
     * Mostrar listado de tasas
     */
    public function index()
    {
        $rates = ExchangeRate::orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(30);
        
        $currentRate = ExchangeRate::getCurrentRate();
        
        return view('exchange-rates.index', compact('rates', 'currentRate'));
    }

    /**
     * Registrar nueva tasa
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rate' => 'required|numeric|min:0.01',
            'date' => 'required|date|unique:exchange_rates,date',
        ]);

        // Verificar que la fecha no sea futura
        $date = Carbon::parse($validated['date']);
        if ($date->isAfter(Carbon::today())) {
            return back()->with('error', 'No se pueden registrar tasas para fechas futuras.');
        }

        // Si ya existe una tasa para esta fecha, actualizarla
        $existingRate = ExchangeRate::whereDate('date', $validated['date'])->first();
        
        if ($existingRate) {
            return back()->with('error', 'Ya existe una tasa registrada para esta fecha. Utilice la opción de editar.');
        }

        // Crear nueva tasa (el boot del modelo desactivará las anteriores)
        ExchangeRate::create([
            'rate' => $validated['rate'],
            'date' => $validated['date'],
            'user_id' => auth()->id(),
            'active' => true,
        ]);

        return redirect()->route('exchange-rates.index')
            ->with('success', 'Tasa de cambio registrada exitosamente para el ' . $date->format('d/m/Y'));
    }

    /**
     * Actualizar tasa existente
     */
    public function update(Request $request, ExchangeRate $exchangeRate)
    {
        $validated = $request->validate([
            'rate' => 'required|numeric|min:0.01',
        ]);

        $exchangeRate->update([
            'rate' => $validated['rate'],
        ]);

        return back()->with('success', 'Tasa actualizada exitosamente.');
    }

    /**
     * Activar una tasa específica
     */
    public function activate(ExchangeRate $exchangeRate)
    {
        // Desactivar todas las tasas
        ExchangeRate::where('active', true)->update(['active' => false]);
        
        // Activar esta tasa
        $exchangeRate->update(['active' => true]);

        return back()->with('success', 'Tasa del ' . $exchangeRate->date->format('d/m/Y') . ' activada.');
    }

    /**
     * Eliminar tasa
     */
    public function destroy(ExchangeRate $exchangeRate)
    {
        // No permitir eliminar si es la única tasa activa
        $activeCount = ExchangeRate::where('active', true)->count();
        
        if ($exchangeRate->active && $activeCount <= 1) {
            return back()->with('error', 'No se puede eliminar la única tasa activa. Active otra tasa primero.');
        }

        $exchangeRate->delete();

        return back()->with('success', 'Tasa eliminada exitosamente.');
    }
}