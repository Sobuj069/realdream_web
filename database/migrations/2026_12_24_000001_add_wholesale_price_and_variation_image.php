<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'wholesale_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->decimal('wholesale_price', 15, 2)->default(0)->after('selling_price');
            });
        }

        if (Schema::hasTable('product_variations') && !Schema::hasColumn('product_variations', 'image')) {
            Schema::table('product_variations', function (Blueprint $table) {
                $table->string('image')->nullable()->after('variation_id');
            });
        }

        if (Schema::hasTable('invoices') && !Schema::hasColumn('invoices', 'price_type')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->string('price_type', 20)->default('retail')->after('sale_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'wholesale_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('wholesale_price');
            });
        }

        if (Schema::hasTable('product_variations') && Schema::hasColumn('product_variations', 'image')) {
            Schema::table('product_variations', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }

        if (Schema::hasTable('invoices') && Schema::hasColumn('invoices', 'price_type')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropColumn('price_type');
            });
        }
    }
};
