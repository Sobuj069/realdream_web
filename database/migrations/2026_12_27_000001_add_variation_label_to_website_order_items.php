<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Supplier;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('website_order_items')) {
            Schema::table('website_order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('website_order_items', 'product_variation_id')) {
                    $table->unsignedBigInteger('product_variation_id')->nullable()->after('product_id')->index();
                }
                if (!Schema::hasColumn('website_order_items', 'variant_label')) {
                    $table->string('variant_label', 255)->nullable()->after('product_variation_id');
                }
            });
        }

        // Guarantee every existing branch (including Default Branch) has Walk-in Customer & Supplier
        if (Schema::hasTable('branches') && Schema::hasTable('suppliers') && Schema::hasTable('customers')) {
            foreach (Branch::withoutGlobalScopes()->get() as $branch) {
                Customer::ensureWalkInForBranch((int) $branch->id);
                Supplier::ensureWalkInForBranch((int) $branch->id);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('website_order_items') && Schema::hasColumn('website_order_items', 'variant_label')) {
            Schema::table('website_order_items', function (Blueprint $table) {
                $table->dropColumn('variant_label');
            });
        }
    }
};
