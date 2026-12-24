<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('child_categories')) {
            Schema::create('child_categories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('category_id')->index();
                $table->unsignedBigInteger('sub_category_id')->index();
                $table->string('name');
                $table->string('slug')->nullable()->index();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'child_category_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('child_category_id')->nullable()->after('sub_category_id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'child_category_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('child_category_id');
            });
        }

        Schema::dropIfExists('child_categories');
    }
};
