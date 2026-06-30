<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->orderBy('name')
            ->paginate(15);

        $categories = Category::active()->get();
        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        $exchangeRate = ExchangeRate::getCurrentRate();
        return view('products.create', compact('categories', 'exchangeRate'));
    }

    public function store(Request $request)
    {
        // Validación básica
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:products,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'purchase_price_bs' => 'required|numeric|min:0',
            'purchase_price_usd' => 'required|numeric|min:0',
            'price_bs' => 'required|numeric|min:0',
            'price_usd' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'iva_percentage' => 'required|numeric|min:0|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

      try {
            // Procesar imagen si existe
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('products', 'public');
            }

            // Calcular márgenes de ganancia
            $validated['profit_margin_bs'] = round($validated['price_bs'] - $validated['purchase_price_bs'], 2);
            $validated['profit_margin_usd'] = round($validated['price_usd'] - $validated['purchase_price_usd'], 2);
            
            // Calcular porcentaje de ganancia
            if ($validated['purchase_price_bs'] > 0) {
                $validated['profit_percentage'] = round(
                    (($validated['price_bs'] - $validated['purchase_price_bs']) / $validated['purchase_price_bs']) * 100, 
                    2
                );
            } else {
                $validated['profit_percentage'] = 0;
            }

            // Asegurar que active sea true
            $validated['active'] = true;

            // Crear producto
            $product = Product::create($validated);

            return redirect()
                ->route('products.index')
                ->with('success', '✅ Producto creado exitosamente: ' . $product->name);

        } catch (\Exception $e) {
            // Eliminar imagen si se subió y hubo error
            if (isset($validated['image']) && Storage::disk('public')->exists($validated['image'])) {
                Storage::disk('public')->delete($validated['image']);
            }

            // Guardar error en log
            Log::error('Error al crear producto: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'user_id' => auth()->id(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Error al crear el producto: ' . $e->getMessage());
        }

    }

    public function edit(Product $product)
    {
        $categories = Category::active()->get();
        $exchangeRate = ExchangeRate::getCurrentRate();
        return view('products.edit', compact('product', 'categories', 'exchangeRate'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:products,code,' . $product->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'purchase_price_bs' => 'required|numeric|min:0',
            'purchase_price_usd' => 'required|numeric|min:0',
            'price_bs' => 'required|numeric|min:0',
            'price_usd' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'iva_percentage' => 'required|numeric|min:0|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::beginTransaction();

            if ($request->hasFile('image')) {
                // Eliminar imagen anterior
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
                $validated['image'] = $request->file('image')->store('products', 'public');
            }

            // Calcular márgenes
            $validated['profit_margin_bs'] = round($validated['price_bs'] - $validated['purchase_price_bs'], 2);
            $validated['profit_margin_usd'] = round($validated['price_usd'] - $validated['purchase_price_usd'], 2);
            
            if ($validated['purchase_price_bs'] > 0) {
                $validated['profit_percentage'] = round(
                    (($validated['price_bs'] - $validated['purchase_price_bs']) / $validated['purchase_price_bs']) * 100, 
                    2
                );
            } else {
                $validated['profit_percentage'] = 0;
            }

            $product->update($validated);

            DB::commit();

            return redirect()
                ->route('products.index')
                ->with('success', 'Producto actualizado exitosamente: ' . $product->name);

        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($validated['image'])) {
                Storage::disk('public')->delete($validated['image']);
            }

            Log::error('Error al actualizar producto: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Error al actualizar el producto: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        $product->update(['active' => false]);
        return back()->with('success', 'Producto desactivado exitosamente.');
    }

   public function searchAjax(Request $request)
{
    $search = $request->get('q', '');
   // dd($search);
    $products = Product::where('active', true)
        ->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%");
        })
        ->where('stock', '>', 0)
        ->select('id', 'name', 'code', 'price_bs', 'price_usd', 'iva_percentage', 'stock')
        ->take(10)
        ->get();
       // dd($products);

    return response()->json($products);
}
}