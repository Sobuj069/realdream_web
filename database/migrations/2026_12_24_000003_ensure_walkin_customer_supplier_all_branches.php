<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Supplier;

return new class extends Migration
{
    public function up(): void
    {
        // Replace global customers_phone_unique with per-branch composite unique index
        $indexes = collect(DB::select("SHOW INDEX FROM `customers`"))->pluck('Key_name')->unique()->values()->all();
        if (in_array('customers_phone_unique', $indexes, true)) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropUnique('customers_phone_unique');
            });
        }
        if (!in_array('customers_branch_phone_unique', $indexes, true)) {
            Schema::table('customers', function (Blueprint $table) {
                $table->unique(['branch_id', 'phone'], 'customers_branch_phone_unique');
            });
        }

        $branches = Branch::withoutGlobalScopes()->get();
        foreach ($branches as $branch) {
            Customer::ensureWalkInForBranch((int) $branch->id);
            Supplier::ensureWalkInForBranch((int) $branch->id);
        }
    }

    public function down(): void
    {
        // Non-destructive: keep existing Walk-in records intact
    }
};
