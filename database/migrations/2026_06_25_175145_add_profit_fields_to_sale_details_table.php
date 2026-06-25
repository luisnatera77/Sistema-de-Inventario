<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sale_details', function (Blueprint $table) {
            // Solo agregar si no existen
            if (!Schema::hasColumn('sale_details', 'purchase_price_bs')) {
                $table->decimal('purchase_price_bs', 10, 2)->after('price_usd')->default(0);
            }
            if (!Schema::hasColumn('sale_details', 'purchase_price_usd')) {
                $table->decimal('purchase_price_usd', 10, 2)->after('purchase_price_bs')->default(0);
            }
            if (!Schema::hasColumn('sale_details', 'profit_bs')) {
                $table->decimal('profit_bs', 10, 2)->after('subtotal_usd')->default(0);
            }
            if (!Schema::hasColumn('sale_details', 'profit_usd')) {
                $table->decimal('profit_usd', 10, 2)->after('profit_bs')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('sale_details', function (Blueprint $table) {
            $table->dropColumn(['purchase_price_bs', 'purchase_price_usd', 'profit_bs', 'profit_usd']);
        });
    }
};