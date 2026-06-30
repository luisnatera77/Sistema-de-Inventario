<?php

namespace App\Http\Controllers;

use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExchangeRateController extends Controller
{
    /**
     * Mostrar listado de tasas (accesible para admin y cajero)
     */
    public function index()
    {
        $rates = ExchangeRate::with('user')
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(30);
        
        $currentRate = ExchangeRate::getCurrentRate();
        
        return view('exchange-rates.index', compact('rates', 'currentRate'));
    }

    /**
     * Registrar nueva tasa (admin y cajero)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rate' => 'required|numeric|min:0.01',
            'date' => 'required|date',
        ]);

        // Verificar que la fecha no sea futura
        $date = Carbon::parse($validated['date']);
        if ($date->isAfter(Carbon::today())) {
            return back()->with('error', 'No se pueden registrar tasas para fechas futuras.');
        }

        // Verificar si ya existe una tasa para esta fecha
        $existingRate = ExchangeRate::whereDate('date', $validated['date'])->first();
        
        if ($existingRate) {
            // Si existe, actualizarla
            $existingRate->update([
                'rate' => $validated['rate'],
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('exchange-rates.index')
                ->with('success', 'Tasa del ' . $date->format('d/m/Y') . ' actualizada exitosamente.');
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
     * Actualizar tasa existente (admin y cajero)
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
     * Activar una tasa específica (admin y cajero)
     */
    public function activate(ExchangeRate $exchangeRate)
    {
        // Desactivar todas las tasas
        ExchangeRate::where('active', true)->update(['active' => false]);
        
        // Activar esta tasa
        $exchangeRate->update(['active' => true]);

        return back()->with('success', 'Tasa del ' . $exchangeRate->date->format('d/m/Y') . ' activada exitosamente.');
    }

    /**
     * Eliminar tasa (admin y cajero)
     */
    public function destroy(ExchangeRate $exchangeRate)
    {
        // No permitir eliminar si es la única tasa
        $totalRates = ExchangeRate::count();
        
        if ($totalRates <= 1) {
            return back()->with('error', 'No se puede eliminar la única tasa registrada. Debe existir al menos una tasa en el sistema.');
        }

        // Si es la tasa activa, activar la siguiente más reciente
        if ($exchangeRate->active) {
            $exchangeRate->delete();
            
            $newActiveRate = ExchangeRate::latest('date')->first();
            if ($newActiveRate) {
                $newActiveRate->update(['active' => true]);
            }
        } else {
            $exchangeRate->delete();
        }

        return back()->with('success', 'Tasa eliminada exitosamente.');
    }
}