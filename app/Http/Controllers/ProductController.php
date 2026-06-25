<?php
// app/Http/Controllers/ProductController.php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use app\Models\InventoryMovement;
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
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
  {
    $validated = $request->validate([
        'code' => 'required|unique:products',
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
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('products', 'public');
    }

    $initialStock = $validated['stock'];
    $product = Product::create($validated);

    // Si hay stock inicial, registrar como entrada
    if ($initialStock > 0) {
        InventoryMovement::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'type' => 'entrada',
            'quantity' => $initialStock,
            'stock_before' => 0,
            'stock_after' => $initialStock,
            'unit_price_bs' => $validated['purchase_price_bs'],
            'unit_price_usd' => $validated['purchase_price_usd'],
            'reference' => 'INI-' . $product->code,
            'notes' => 'Stock inicial al crear producto',
        ]);
    }

    return redirect()->route('products.index')
        ->with('success', 'Producto creado exitosamente.');
}

    public function edit(Product $product)
    {
        $categories = Category::active()->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'code' => 'required|unique:products,code,' . $product->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'price_bs' => 'required|numeric|min:0',
            'price_usd' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'iva_percentage' => 'required|numeric|min:0|max:100',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Product $product)
    {
        $product->update(['active' => false]);
        return back()->with('success', 'Producto desactivado exitosamente.');
    }

    public function searchAjax(Request $request)
    {
        $search = $request->get('q');
        
        $products = Product::active()
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            })
            ->where('stock', '>', 0)
            ->select('id', 'name', 'code', 'price_bs', 'price_usd', 'iva_percentage', 'stock')
            ->take(10)
            ->get();

        return response()->json($products);
    }
}