<?php
// app/Http/Controllers/AdminController.php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $todayStats = [
            'count' => Sale::completed()->today()->count(),
            'total_bs' => Sale::completed()->today()->sum('total_bs'),
            'total_usd' => Sale::completed()->today()->sum('total_usd'),
        ];

        $monthStats = [
            'count' => Sale::completed()->thisMonth()->count(),
            'total_bs' => Sale::completed()->thisMonth()->sum('total_bs'),
            'total_usd' => Sale::completed()->thisMonth()->sum('total_usd'),
            'average_bs' => Sale::completed()->thisMonth()->avg('total_bs') ?? 0,
        ];

        $lowStockProducts = Product::active()->lowStock()->count();
        $totalProducts = Product::active()->count();
        $totalClients = \App\Models\Client::active()->count();
        $currentRate = ExchangeRate::getCurrentRate();

        $lastSales = Sale::with(['client', 'user'])
            ->completed()
            ->latest()
            ->take(10)
            ->get();

        $salesByDay = Sale::completed()
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total_bs) as total_bs, SUM(total_usd) as total_usd')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'todayStats', 'monthStats', 'lowStockProducts',
            'totalProducts', 'totalClients', 'currentRate',
            'lastSales', 'salesByDay'
        ));
    }

    public function users()
    {
         $users = User::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
      $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,cajero',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'active' => true,
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'Usuario creado exitosamente.');
    }

    public function updateUser(Request $request, User $user)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'role' => 'sometimes|required|in:admin,cajero',
            'active' => 'sometimes|boolean',
            'password' => 'sometimes|nullable|string|min:8|confirmed',
        ]);
        // No permitir desactivar el último administrador
        if (isset($validated['active']) && $validated['active'] == false) {
            $adminCount = User::where('role', 'admin')->where('active', true)->count();
            if ($user->role === 'admin' && $adminCount <= 1) {
                return back()->with('error', 'No se puede desactivar el último administrador activo.');
            }
        }
         // Si se proporciona contraseña, actualizarla
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        $message = 'Usuario actualizado exitosamente.';
        if (isset($validated['password'])) {
            $message .= ' La contraseña ha sido cambiada.';
        }

        return redirect()->route('admin.users')->with('success', $message);
    }
}