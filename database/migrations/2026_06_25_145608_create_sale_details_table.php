<?php
// database/migrations/2024_01_01_000007_create_sale_details_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained();
            $table->integer('quantity');
            $table->decimal('price_bs', 10, 2);
            $table->decimal('price_usd', 10, 2);
            $table->decimal('iva_percentage', 5, 2);
            $table->decimal('iva_bs', 10, 2);
            $table->decimal('iva_usd', 10, 2);
            $table->decimal('subtotal_bs', 10, 2);
            $table->decimal('subtotal_usd', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_details');
    }
};