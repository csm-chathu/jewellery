<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'selling_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->decimal('selling_price', 12, 2)->nullable()->after('purchase_price');
            });
        }

        // Gold Plated selling prices were entered as purchase price until now
        DB::table('products')
            ->where('material', 'Gold Plated')
            ->whereNull('selling_price')
            ->update(['selling_price' => DB::raw('purchase_price')]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('selling_price');
        });
    }
};
