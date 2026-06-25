<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\ExchangeRate;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        // Estadísticas del cajero del día
        $today = Carbon::today();
        $todaySales = Sale::where('user_id', $user->id)
            ->completed()
            ->whereDate('created_at', $today);
        
        $todayStats = [
            'count' => $todaySales->count(),
            'total_bs' => $todaySales->sum('total_bs'),
            'total_usd' => $todaySales->sum('total_usd'),
        ];

        // Últimas ventas del cajero
        $lastSales = Sale::with('client')
            ->where('user_id', $user->id)
            ->completed()
            ->latest()
            ->take(10)
            ->get();

        // Tasa actual
        $currentRate = ExchangeRate::getCurrentRate();

        return view('dashboard.cajero', compact('todayStats', 'lastSales', 'currentRate'));
    }
}