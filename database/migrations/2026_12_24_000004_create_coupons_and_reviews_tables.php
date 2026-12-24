<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
use App\Models\BusinessSetting;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->enum('type', ['fixed', 'percent'])->default('fixed');
                $table->decimal('value', 12, 2)->default(0);
                $table->decimal('min_order_amount', 12, 2)->default(0);
                $table->decimal('max_discount_amount', 12, 2)->nullable();
                $table->unsignedInteger('usage_limit')->nullable();
                $table->unsignedInteger('used_count')->default(0);
                $table->dateTime('expires_at')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('product_reviews')) {
            Schema::create('product_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id')->index();
                $table->string('customer_name', 120);
                $table->string('customer_phone', 30)->nullable();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('comment');
                $table->boolean('is_verified')->default(false);
                $table->tinyInteger('status')->default(0)->comment('0=pending, 1=approved');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('website_orders') && !Schema::hasColumn('website_orders', 'coupon_code')) {
            Schema::table('website_orders', function (Blueprint $table) {
                $table->string('coupon_code', 60)->nullable()->after('discount');
            });
        }

        // Seed sensible default storefront settings only if missing
        $defaults = [
            'site_tagline' => 'EXCLUSIVE COLLECTION',
            'delivery_charge_inside_dhaka' => '100',
            'delivery_charge_outside_dhaka' => '150',
            'delivery_note_text' => 'Delivery 1-3 Day, Payment In Cash',
            'nav_category_limit' => '8',
            'footer_category_limit' => '10',
            'product_default_features' => "100% Authentic & Quality Checked Product\nFast 1-3 Days Delivery Across Bangladesh\nCash on Delivery Available\nEasy 48-Hour Return & Exchange Policy",
            'delivery_return_policy_html' => '<p><strong>ডেলিভারি সময়:</strong> ঢাকা সিটির ভিতরে ১-২ কার্যদিবস এবং ঢাকার বাইরে ২-৩ কার্যদিবসের মধ্যে হোম ডেলিভারি।</p><p><strong>ডেলিভারি চার্জ:</strong> ঢাকার ভিতরে ও বাইরে চেকআউট পেজে নির্ধারিত চার্জ প্রযোজ্য (ক্যাশ অন ডেলিভারি সুবিধা)।</p><p><strong>রিটার্ন ও এক্সচেঞ্জ পলিসি:</strong> পণ্য হাতে পাওয়ার ৪৮ ঘণ্টার মধ্যে কোনো সমস্যা বা ত্রুটি থাকলে আমাদের কাস্টমার কেয়ারে যোগাযোগ করে সহজেই এক্সচেঞ্জ বা রিটার্ন করতে পারবেন।</p>',
            'social_facebook' => '',
            'social_instagram' => '',
            'social_youtube' => '',
            'hero_fallback_eyebrow' => 'NEW SEASON ARRIVALS',
            'hero_fallback_subtitle' => 'Discover curated collections with fast cash-on-delivery across Bangladesh.',
            'hero_fallback_button_text' => 'Shop Collection',
        ];

        foreach ($defaults as $type => $value) {
            $exists = BusinessSetting::where('type', $type)->exists();
            if (!$exists) {
                BusinessSetting::create(['type' => $type, 'value' => $value]);
            }
        }

        Cache::forget('business_settings');
    }

    public function down(): void
    {
        if (Schema::hasTable('website_orders') && Schema::hasColumn('website_orders', 'coupon_code')) {
            Schema::table('website_orders', function (Blueprint $table) {
                $table->dropColumn('coupon_code');
            });
        }
        Schema::dropIfExists('product_reviews');
        Schema::dropIfExists('coupons');
    }
};
