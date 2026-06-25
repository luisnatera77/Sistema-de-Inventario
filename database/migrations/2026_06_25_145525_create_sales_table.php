<?php
// database/migrations/2024_01_01_000006_create_sales_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('client_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->decimal('subtotal_bs', 10, 2);
            $table->decimal('subtotal_usd', 10, 2);
            $table->decimal('iva_bs', 10, 2);
            $table->decimal('iva_usd', 10, 2);
            $table->decimal('total_bs', 10, 2);
            $table->decimal('total_usd', 10, 2);
            $table->decimal('exchange_rate', 10, 2);
            $table->enum('payment_method', ['cash_bs', 'cash_usd', 'transfer_bs', 'transfer_usd', 'mixed']);
            $table->text('notes')->nullable();
            $table->enum('status', ['completed', 'cancelled'])->default('completed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};