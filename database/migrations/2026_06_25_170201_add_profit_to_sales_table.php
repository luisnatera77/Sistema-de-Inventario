<?php
// database/migrations/2024_01_01_000010_add_profit_to_sales_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->decimal('total_cost_bs', 10, 2)->after('total_usd')->default(0);
            $table->decimal('total_cost_usd', 10, 2)->after('total_cost_bs')->default(0);
            $table->decimal('total_profit_bs', 10, 2)->after('total_cost_usd')->default(0);
            $table->decimal('total_profit_usd', 10, 2)->after('total_profit_bs')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn([
                'total_cost_bs',
                'total_cost_usd',
                'total_profit_bs',
                'total_profit_usd'
            ]);
        });
    }
};