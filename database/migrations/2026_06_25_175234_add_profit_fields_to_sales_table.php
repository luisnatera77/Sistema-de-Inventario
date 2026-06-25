<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'total_cost_bs')) {
                $table->decimal('total_cost_bs', 10, 2)->after('total_usd')->default(0);
            }
            if (!Schema::hasColumn('sales', 'total_cost_usd')) {
                $table->decimal('total_cost_usd', 10, 2)->after('total_cost_bs')->default(0);
            }
            if (!Schema::hasColumn('sales', 'total_profit_bs')) {
                $table->decimal('total_profit_bs', 10, 2)->after('total_cost_usd')->default(0);
            }
            if (!Schema::hasColumn('sales', 'total_profit_usd')) {
                $table->decimal('total_profit_usd', 10, 2)->after('total_profit_bs')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['total_cost_bs', 'total_cost_usd', 'total_profit_bs', 'total_profit_usd']);
        });
    }
};