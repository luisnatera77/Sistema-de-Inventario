<?php
// app/Http/Controllers/ClientController.php
namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('identification', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15);

        return view('clients.index', compact('clients'));
    }

    public function store(Request $request)
  {
    $validated = $request->validate([
        'identification' => 'required|unique:clients,identification',
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|unique:clients,email',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:500',
    ]);

    $client = Client::create($validated);

    // Si la petición es AJAX/JSON, devolver JSON
    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Cliente registrado exitosamente',
            'client' => [
                'id' => $client->id,
                'name' => $client->name,
                'identification' => $client->identification,
                'phone' => $client->phone,
                'email' => $client->email,
            ]
        ], 201);
    }

    // Si es petición normal, redirigir
    return redirect()->back()->with('success', 'Cliente registrado exitosamente.');
}

    public function show(Client $client)
    {
        $sales = $client->sales()->with('details.product')->completed()->latest()->take(10)->get();
        return view('clients.show', compact('client', 'sales'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'identification' => 'required|unique:clients,identification,' . $client->id,
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $client->update($validated);

        return back()->with('success', 'Cliente actualizado exitosamente.');
    }

    public function searchAjax(Request $request)
    {
        $search = $request->get('q');
        
        $clients = Client::where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('identification', 'like', "%{$search}%");
            })
            ->select('id', 'name', 'identification', 'phone')
            ->take(10)
            ->get();

        return response()->json($clients);
    }
}