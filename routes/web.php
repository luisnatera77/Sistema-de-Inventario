<?php
// routes/web.php
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ExchangeRateController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InventoryController;
use App\Models\ExchangeRate;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\EmergencyRecoveryController;

// En routes/web.php (temporal)
// RUTA DE PRUEBA - BORRAR DESPUÉS
Route::get('/test-api', function () {
    $products = \App\Models\Product::take(5)->get();
    return response()->json($products);
});
// RUTA TEMPORAL PARA PRUEBA - BORRAR DESPUÉS
Route::get('/test-create-product', function () {
    try {
        $product = new App\Models\Product();
        $product->code = 'TEST-' . time();
        $product->name = 'Producto de Prueba';
        $product->category_id = 1;
        $product->purchase_price_bs = 100;
        $product->purchase_price_usd = 2.80;
        $product->price_bs = 150;
        $product->price_usd = 4.20;
        $product->stock = 10;
        $product->min_stock = 5;
        $product->iva_percentage = 16;
        $product->profit_margin_bs = 50;
        $product->profit_margin_usd = 1.40;
        $product->profit_percentage = 50;
        $product->active = true;
        $product->save();
        
        return '✅ Producto creado exitosamente: ' . $product->name . ' (ID: ' . $product->id . ')';
        
    } catch (\Exception $e) {
        return '❌ ERROR: ' . $e->getMessage() . 
               '<br><br>Archivo: ' . $e->getFile() . 
               '<br>Línea: ' . $e->getLine() .
               '<br><br>Trace: <pre>' . $e->getTraceAsString() . '</pre>';
    }
})->middleware('auth');
Route::get('/test-report', function () {
    $sales = \App\Models\Sale::with(['client', 'user'])->completed()->take(5)->get();
    $totals = [
        'count' => $sales->count(),
        'total_bs' => $sales->sum('total_bs'),
        'total_usd' => $sales->sum('total_usd'),
        'subtotal_bs' => $sales->sum('subtotal_bs'),
        'iva_bs' => $sales->sum('iva_bs'),
        'subtotal_usd' => $sales->sum('subtotal_usd'),
        'iva_usd' => $sales->sum('iva_usd'),
    ];
    $date = now()->toDateString();
    
    return view('reports.daily-sales', compact('sales', 'totals', 'date'));
})->middleware('auth');

// En routes/web.php (temporal para prueba)
Route::get('/check-sales-rates', function () {
    $sales = \App\Models\Sale::with('client')->latest()->take(10)->get();
    
    echo "<h2>Últimas 10 ventas y sus tasas:</h2>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Factura</th><th>Fecha</th><th>Total Bs</th><th>Total $</th><th>Tasa Usada</th></tr>";
    
    foreach ($sales as $sale) {
        echo "<tr>";
        echo "<td>{$sale->invoice_number}</td>";
        echo "<td>{$sale->created_at->format('d/m/Y H:i')}</td>";
        echo "<td>Bs. " . number_format($sale->total_bs, 2) . "</td>";
        echo "<td>$ " . number_format($sale->total_usd, 2) . "</td>";
        echo "<td><strong>Bs. " . number_format($sale->exchange_rate, 2) . "/$</strong></td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<hr>";
    echo "<p>Tasa actual del sistema: <strong>Bs. " . number_format(\App\Models\ExchangeRate::getCurrentRate(), 2) . "/$</strong></p>";
    echo "<p><small>Nota: La tasa actual es para nuevas ventas. Las ventas anteriores mantienen su tasa histórica.</small></p>";
})->middleware('auth');
//

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

       // Recuperación de contraseña
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');
    
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->name('password.email');
    
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])
        ->name('password.reset');
    
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])
        ->name('password.update');

        // Recuperación de emergencia
    Route::get('/emergency-recovery', [EmergencyRecoveryController::class, 'showEmergencyForm'])
        ->name('password.emergency');
    
    Route::post('/emergency-recovery', [EmergencyRecoveryController::class, 'emergencyRecovery'])
        ->name('password.emergency.recover');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return auth()->user()->isAdmin() 
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pos.index');
    })->name('dashboard');

    // POS
    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos', [POSController::class, 'storeSale'])->name('pos.store');

      Route::resource('exchange-rates', ExchangeRateController::class)->except(['show', 'create', 'edit']);

            Route::post('/exchange-rates/{exchangeRate}/activate', [ExchangeRateController::class, 'activate'])->name('exchange-rates.activate');
 Route::resource('clients', ClientController::class);
    // API AJAX
    Route::prefix('api')->group(function () {
        Route::get('/products/search', [ProductController::class, 'searchAjax']);
        Route::get('/clients/search', [ClientController::class, 'searchAjax']);
          
    });
     // REGISTRO RÁPIDO DE CLIENTE - USA LA MISMA RUTA QUE ADMIN


    // Sales
    Route::get('/sales/{sale}/invoice', [SaleController::class, 'invoice'])->name('sales.invoice');
    Route::get('/sales/{sale}/invoice/pdf', [SaleController::class, 'invoicePdf'])->name('sales.invoice.pdf');
    Route::post('/sales/{sale}/cancel', [SaleController::class, 'cancel'])->name('sales.cancel');

    // Admin Routes
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::resource('products', ProductController::class)->except(['show']);
       // Route::resource('clients', ClientController::class);
      
        Route::resource('categories', CategoryController::class)->except(['show']);


        Route::get('/products/{product}/movements', [InventoryController::class, 'show'])->name('products.show');
Route::post('/products/{product}/add-stock', [InventoryController::class, 'addStock'])->name('products.add-stock');
Route::post('/products/{product}/adjust-stock', [InventoryController::class, 'adjustStock'])->name('products.adjust-stock');
        
        // Reports
        Route::get('/reports/daily-sales', [ReportController::class, 'dailySales'])->name('reports.daily-sales');
        Route::get('/reports/monthly-sales', [ReportController::class, 'monthlySales'])->name('reports.monthly-sales');
        Route::get('/reports/inventory', [ReportController::class, 'inventoryReport'])->name('reports.inventory');
        Route::get('/reports/top-products', [ReportController::class, 'topProducts'])->name('reports.top-products');
        Route::get('/reports/profits', [ReportController::class, 'profitsReport'])->name('reports.profits');
        
        // Users
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');

        
    });
});