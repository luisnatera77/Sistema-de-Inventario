<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->paginate(12);
        
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        // Aceptar tanto JSON como form data normal
        if ($request->isJson()) {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name',
                'description' => 'nullable|string|max:500',
            ]);
        } else {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name',
                'description' => 'nullable|string|max:500',
            ]);
        }

        try {
            $category = Category::create($validated);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'category' => $category,
                    'message' => 'Categoría creada exitosamente.'
                ], 201);
            }

            return redirect()->route('categories.index')
                ->with('success', 'Categoría creada exitosamente.');
                
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al crear la categoría: n' . $e->getMessage()
                ], 422);
            }

            return back()->with('error', 'Error al crear la categoría n.')
                        ->withInput();
        }
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
        ]);

        try {
            $category->update($validated);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'category' => $category,
                    'message' => 'Categoría actualizada exitosamente.'
                ]);
            }

            return redirect()->route('categories.index')
                ->with('success', 'Categoría actualizada exitosamente.');
                
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al actualizar la categoría.'
                ], 422);
            }

            return back()->with('error', 'Error al actualizar la categoría.');
        }
    }

    public function destroy(Category $category)
    {
        // Verificar si tiene productos activos
        if ($category->products()->where('active', true)->count() > 0) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede desactivar la categoría porque tiene productos activos asociados.'
                ], 422);
            }

            return redirect()->route('categories.index')
                ->with('error', 'No se puede desactivar la categoría porque tiene productos activos asociados.');
        }

        $category->update(['active' => !$category->active]);
        
        $status = $category->active ? 'activada' : 'desactivada';

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Categoría {$status} exitosamente."
            ]);
        }

        return redirect()->route('categories.index')
            ->with('success', "Categoría {$status} exitosamente.");
    }
}