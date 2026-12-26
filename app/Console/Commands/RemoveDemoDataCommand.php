<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\BankTransaction;
use App\Models\Banner;
use App\Models\BranchCategory;
use App\Models\BranchProduct;
use App\Models\Category;
use App\Models\ChildCategory;
use App\Models\Coupon;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeLedger;
use App\Models\EmployeePayments;
use App\Models\EmployeeSalaryHistory;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductVariation;
use App\Models\SalarySheet;
use App\Models\SubCategory;
use App\Models\Transaction;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RemoveDemoDataCommand extends Command
{
    protected $signature = 'demo:clear
                            {--section=all : Which demo records to remove (all, catalog, payroll)}
                            {--force : Skip confirmation prompt}';

    protected $description = 'Safely remove seeded dummy data (Robe catalog, banners, reviews, coupons, and demo payroll records) without touching real client data.';

    public function handle(): int
    {
        $section = strtolower((string) $this->option('section'));
        if (!in_array($section, ['all', 'catalog', 'payroll'], true)) {
            $this->error("Invalid --section value '{$section}'. Allowed: all, catalog, payroll");
            return self::FAILURE;
        }

        if (!$this->option('force')) {
            if (!$this->confirm("Remove seeded dummy data (section: {$section})? Real user records will NOT be touched.", true)) {
                $this->info('Cancelled.');
                return self::SUCCESS;
            }
        }

        $stats = [];

        DB::transaction(function () use ($section, &$stats) {
            if ($section === 'all' || $section === 'payroll') {
                $this->clearPayrollDemo($stats);
            }

            if ($section === 'all' || $section === 'catalog') {
                $this->clearCatalogDemo($stats);
            }
        });

        Cache::flush();

        $rows = [];
        foreach ($stats as $label => $count) {
            $rows[] = [$label, $count];
        }
        $this->table(['Demo Data Table', 'Removed Rows'], $rows);
        $this->info('Dummy data cleared and caches flushed successfully!');
        $this->line('You can re-seed anytime with: <fg=yellow>php artisan db:seed --class=DemoDataSeeder</>');

        return self::SUCCESS;
    }

    private function clearPayrollDemo(array &$stats): void
    {
        $demoEmpIds = Employee::whereIn('phone', DemoDataSeeder::DEMO_EMPLOYEE_PHONES)->pluck('id')->all();

        $stats['employee_ledgers'] = $demoEmpIds ? EmployeeLedger::whereIn('employee_id', $demoEmpIds)->delete() : 0;
        $stats['employee_salary_histories'] = $demoEmpIds ? EmployeeSalaryHistory::whereIn('employee_id', $demoEmpIds)->delete() : 0;
        $stats['salary_sheets'] = $demoEmpIds ? SalarySheet::whereIn('employee_id', $demoEmpIds)->delete() : 0;
        $stats['employee_payments'] = $demoEmpIds ? EmployeePayments::whereIn('employee_id', $demoEmpIds)->delete() : 0;
        $stats['attendances'] = $demoEmpIds ? Attendance::whereIn('employee_id', $demoEmpIds)->delete() : 0;
        $stats['payroll_transactions'] = $demoEmpIds ? Transaction::whereIn('employee_id', $demoEmpIds)->delete() : 0;
        $stats['payroll_bank_transactions'] = $demoEmpIds ? BankTransaction::whereIn('employee_id', $demoEmpIds)->delete() : 0;
        $stats['employees'] = $demoEmpIds ? Employee::whereIn('id', $demoEmpIds)->delete() : 0;

        // Clean up demo-only departments & designations only if unused
        $deptDeleted = 0;
        foreach (Department::whereIn('name', DemoDataSeeder::DEMO_DEPARTMENTS)->get() as $dept) {
            if (!Employee::where('department_id', $dept->id)->exists()) {
                $dept->delete();
                $deptDeleted++;
            }
        }
        $stats['departments (unused demo)'] = $deptDeleted;

        $desgDeleted = 0;
        foreach (Designation::whereIn('name', DemoDataSeeder::DEMO_DESIGNATIONS)->get() as $desg) {
            if (!Employee::where('designation_id', $desg->id)->exists()) {
                $desg->delete();
                $desgDeleted++;
            }
        }
        $stats['designations (unused demo)'] = $desgDeleted;
    }

    private function clearCatalogDemo(array &$stats): void
    {
        $jsonPath = database_path('seeders/data/demo_data.json');
        $demoData = file_exists($jsonPath) ? (json_decode(file_get_contents($jsonPath), true) ?: []) : [];

        $demoBarcodes = array_column($demoData['products'] ?? [], 'barcode');
        $demoBannerImages = array_column($demoData['banners'] ?? [], 'image');
        $demoCatNames = array_column($demoData['categories'] ?? [], 'name');
        $demoSubNames = array_unique(array_column($demoData['sub_categories'] ?? [], 'name'));
        $demoChildSlugs = array_unique(array_column($demoData['child_categories'] ?? [], 'slug'));

        // Reviews & Coupons
        $stats['product_reviews'] = ProductReview::whereIn('customer_phone', DemoDataSeeder::DEMO_REVIEW_PHONES)
            ->orWhere('comment', 'LIKE', '[DEMO]%')
            ->delete();

        $stats['coupons'] = Coupon::whereIn('code', DemoDataSeeder::DEMO_COUPON_CODES)->delete();

        // Demo Products (matched by exact demo barcode OR robe_prod_* thumbnail)
        $demoProductIds = Product::where(function ($q) use ($demoBarcodes) {
            if (!empty($demoBarcodes)) {
                $q->whereIn('barcode', $demoBarcodes);
            }
            $q->orWhere('thumbnail', 'LIKE', 'robe_prod_%');
        })->pluck('id')->all();

        $stats['homepage_section_products'] = $demoProductIds
            ? DB::table('homepage_section_products')->whereIn('product_id', $demoProductIds)->delete()
            : 0;
        $stats['product_variations'] = $demoProductIds
            ? ProductVariation::whereIn('product_id', $demoProductIds)->delete()
            : 0;
        $stats['branch_products'] = $demoProductIds
            ? BranchProduct::whereIn('product_id', $demoProductIds)->delete()
            : 0;
        $stats['products'] = $demoProductIds
            ? Product::whereIn('id', $demoProductIds)->delete()
            : 0;

        // Child Categories (only delete if zero remaining real products)
        $childDeleted = 0;
        if (!empty($demoChildSlugs)) {
            foreach (ChildCategory::whereIn('slug', $demoChildSlugs)->get() as $ch) {
                if (!Product::where('child_category_id', $ch->id)->exists()) {
                    $ch->delete();
                    $childDeleted++;
                }
            }
        }
        $stats['child_categories'] = $childDeleted;

        // Sub Categories (only delete if zero remaining products & zero child categories)
        $subDeleted = 0;
        if (!empty($demoSubNames)) {
            foreach (SubCategory::whereIn('name', $demoSubNames)->get() as $sub) {
                $hasProds = Product::where('sub_category_id', $sub->id)->exists();
                $hasChildren = ChildCategory::where('sub_category_id', $sub->id)->exists();
                if (!$hasProds && !$hasChildren) {
                    $sub->delete();
                    $subDeleted++;
                }
            }
        }
        $stats['sub_categories'] = $subDeleted;

        // Categories (never delete General id=1; only delete if zero products & zero subcategories)
        $catDeleted = 0;
        if (!empty($demoCatNames)) {
            foreach (Category::where('id', '!=', 1)->whereIn('name', $demoCatNames)->get() as $cat) {
                $hasProds = Product::where('category_id', $cat->id)->exists();
                $hasSubs = SubCategory::where('category_id', $cat->id)->exists();
                if (!$hasProds && !$hasSubs) {
                    BranchCategory::where('category_id', $cat->id)->delete();
                    $cat->delete();
                    $catDeleted++;
                }
            }
        }
        $stats['categories'] = $catDeleted;

        // Banners (only exact demo robe_banner_* images)
        $stats['banners'] = Banner::where(function ($q) use ($demoBannerImages) {
            if (!empty($demoBannerImages)) {
                $q->whereIn('image', $demoBannerImages);
            }
            $q->orWhere('image', 'LIKE', 'robe_banner_%');
        })->delete();
    }
}
