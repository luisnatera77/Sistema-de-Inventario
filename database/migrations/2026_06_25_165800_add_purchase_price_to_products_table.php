<?php
// database/migrations/2024_01_01_000008_add_purchase_price_to_products_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('purchase_price_bs', 10, 2)->after('price_usd')->default(0);
            $table->decimal('purchase_price_usd', 10, 2)->after('purchase_price_bs')->default(0);
            $table->decimal('profit_margin_bs', 10, 2)->after('purchase_price_usd')->default(0);
            $table->decimal('profit_margin_usd', 10, 2)->after('profit_margin_bs')->default(0);
            $table->decimal('profit_percentage', 5, 2)->after('profit_margin_usd')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'purchase_price_bs',
                'purchase_price_usd',
                'profit_margin_bs',
                'profit_margin_usd',
                'profit_percentage'
            ]);
        });
    }
};