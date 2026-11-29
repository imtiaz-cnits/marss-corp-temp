<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('battery_products') && ! Schema::hasColumn('battery_products', 'door_side')) {
            Schema::table('battery_products', function (Blueprint $table) {
                $table->string('door_side')->nullable()->after('sell_price');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('battery_products') && Schema::hasColumn('battery_products', 'door_side')) {
            Schema::table('battery_products', function (Blueprint $table) {
                $table->dropColumn('door_side');
            });
        }
    }
};
