<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->unsignedInteger('stock')->default(20)->after('is_available');
            $table->index('stock');
        });

        // Give the existing menu a realistic spread of stock levels, including
        // a handful of sold-out items so the "Habis" state is visible.
        DB::table('menus')->update([
            'stock' => DB::raw('CASE WHEN id % 13 = 0 THEN 0 ELSE 8 + (id % 9) * 2 END'),
        ]);

        DB::table('menus')->where('stock', 0)->update(['is_available' => false]);
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropIndex(['stock']);
            $table->dropColumn('stock');
        });
    }
};
