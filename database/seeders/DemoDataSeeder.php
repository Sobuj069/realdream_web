<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Banner;
use App\Models\Branch;
use App\Models\BranchBrand;
use App\Models\BranchCategory;
use App\Models\BranchProduct;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ChildCategory;
use App\Models\Coupon;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeLedger;
use App\Models\EmployeePayments;
use App\Models\EmployeeSalaryHistory;
use App\Models\HomepageSection;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductReview;
use App\Models\ProductSize;
use App\Models\ProductVariation;
use App\Models\SalarySheet;
use App\Models\SubCategory;
use App\Models\Transaction;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public const DEMO_BRAND_NAME = 'Real Dream';
    public const DEMO_EMPLOYEE_PHONES = ['01799000101', '01799000102', '01799000103'];
    public const DEMO_REVIEW_PHONES = ['01799000901', '01799000902', '01799000903', '01799000904'];
    public const DEMO_COUPON_CODES = ['DEMO10', 'WELCOME200'];
    public const DEMO_DEPARTMENTS = ['Demo Sales', 'Demo Operations', 'Demo Accounts'];
    public const DEMO_DESIGNATIONS = ['Sales Executive', 'Store Manager', 'Accountant'];

    public function run(): void
    {
        $jsonPath = database_path('seeders/data/demo_data.json');
        if (!file_exists($jsonPath)) {
            $this->command?->error("Demo data file not found: {$jsonPath}");
            return;
        }

        $data = json_decode(file_get_contents($jsonPath), true);
        if (!is_array($data)) {
            $this->command?->error('Invalid JSON in demo_data.json');
            return;
        }

        $adminUserId = User::value('id') ?: 1;
        $branches = Branch::withoutGlobalScopes()->orderBy('id')->get();
        if ($branches->isEmpty()) {
            $branches = collect([
                Branch::create([
                    'name' => 'Real Dream Flagship',
                    'phone' => '01700000000',
                    'address' => 'Dhaka, Bangladesh',
                    'status' => 1,
                ]),
            ]);
        }
        $primaryBranch = $branches->firstWhere('id', '!=', 1) ?? $branches->first();

        $unit = Unit::firstOrCreate(['name' => 'pcs']);
        $brand = Brand::firstOrCreate(
            ['slug' => Str::slug(self::DEMO_BRAND_NAME)],
            ['name' => self::DEMO_BRAND_NAME]
        );
        $bankAccount = BankAccount::where('status', 1)->first() ?? BankAccount::first();

        DB::transaction(function () use ($data, $adminUserId, $branches, $primaryBranch, $unit, $brand, $bankAccount) {
            // 1. Banners
            foreach ($data['banners'] ?? [] as $b) {
                Banner::firstOrCreate(
                    ['image' => $b['image'], 'position' => $b['position']],
                    [
                        'title' => $b['title'],
                        'subtitle' => $b['subtitle'] ?? null,
                        'link' => $b['link'] ?? '/catalog',
                        'order' => $b['order'] ?? 0,
                        'status' => $b['status'] ?? 1,
                    ]
                );
            }

            // 2. Categories
            $catMap = [];
            foreach ($data['categories'] ?? [] as $c) {
                $cat = Category::firstOrCreate(
                    ['name' => $c['name']],
                    [
                        'image' => $c['image'] ?? null,
                        'is_top' => $c['is_top'] ?? 1,
                        'top_order' => $c['top_order'] ?? 0,
                    ]
                );
                if (empty($cat->image) && !empty($c['image'])) {
                    $cat->update(['image' => $c['image']]);
                }
                $catMap[$c['name']] = $cat;

                foreach ($branches as $br) {
                    BranchCategory::firstOrCreate(['branch_id' => $br->id, 'category_id' => $cat->id]);
                }
            }

            // Link Brand to all branches
            foreach ($branches as $br) {
                BranchBrand::firstOrCreate(['branch_id' => $br->id, 'brand_id' => $brand->id]);
            }

            // 3. Sub Categories
            $subMap = [];
            foreach ($data['sub_categories'] ?? [] as $s) {
                $parent = $catMap[$s['category']] ?? null;
                if (!$parent) continue;
                $sub = SubCategory::firstOrCreate(
                    ['category_id' => $parent->id, 'name' => $s['name']]
                );
                $subMap[$s['category'] . '||' . $s['name']] = $sub;
            }

            // 4. Child Categories
            $childMap = [];
            foreach ($data['child_categories'] ?? [] as $ch) {
                $parent = $catMap[$ch['category']] ?? null;
                $sub = $subMap[$ch['category'] . '||' . $ch['sub_category']] ?? null;
                if (!$parent || !$sub) continue;
                $child = ChildCategory::firstOrCreate(
                    ['sub_category_id' => $sub->id, 'slug' => $ch['slug'] ?: Str::slug($ch['name'])],
                    ['category_id' => $parent->id, 'name' => $ch['name']]
                );
                $childMap[$ch['slug']] = $child;
            }

            // 5. Sizes & Colors
            $sizeMap = [];
            foreach ($data['sizes'] ?? [] as $sizeVal) {
                $sz = ProductSize::firstOrCreate(['size' => $sizeVal]);
                $sizeMap[$sizeVal] = $sz;
            }
            $colorMap = [];
            foreach ($data['colors'] ?? [] as $colorVal) {
                $cl = ProductColor::firstOrCreate(['color' => $colorVal]);
                $colorMap[$colorVal] = $cl;
            }

            // 6. Products
            $prodMap = [];
            foreach ($data['products'] ?? [] as $p) {
                $cat = $catMap[$p['category']] ?? null;
                $sub = !empty($p['sub_category']) ? ($subMap[$p['category'] . '||' . $p['sub_category']] ?? null) : null;
                $child = !empty($p['child_category_slug']) ? ($childMap[$p['child_category_slug']] ?? null) : null;

                $product = Product::firstOrCreate(
                    ['barcode' => $p['barcode']],
                    [
                        'name' => $p['name'],
                        'slug' => $p['slug'],
                        'date' => date('Y-m-d'),
                        'is_service' => 0,
                        'category_id' => $cat?->id ?? 1,
                        'sub_category_id' => $sub?->id,
                        'child_category_id' => $child?->id,
                        'brand_id' => $brand->id,
                        'unit_id' => $unit->id,
                        'thumbnail' => $p['thumbnail'],
                        'images' => $p['images'],
                        'description' => $p['description'],
                        'purchase_price' => $p['purchase_price'],
                        'dis_selling_price' => $p['dis_selling_price'],
                        'discount' => $p['discount'],
                        'selling_price' => $p['selling_price'],
                        'wholesale_price' => $p['wholesale_price'] ?? 0,
                        'main_qty' => $p['main_qty'] ?? 20,
                        'status' => $p['status'] ?? 1,
                        'show_on_website' => $p['show_on_website'] ?? 1,
                        'is_flash_deal' => $p['is_flash_deal'] ?? 0,
                        'is_popular' => $p['is_popular'] ?? 0,
                        'is_free_delivery' => $p['is_free_delivery'] ?? 0,
                        'created_by' => $adminUserId,
                    ]
                );
                $prodMap[$p['barcode']] = $product;

                foreach ($branches as $br) {
                    BranchProduct::firstOrCreate(['branch_id' => $br->id, 'product_id' => $product->id]);
                }
            }

            // 7. Variations (with variation-wise images)
            foreach ($data['variations'] ?? [] as $v) {
                $prod = $prodMap[$v['barcode']] ?? null;
                if (!$prod) continue;
                $sz = !empty($v['size']) ? ($sizeMap[$v['size']] ?? null) : null;
                $cl = !empty($v['color']) ? ($colorMap[$v['color']] ?? null) : null;

                ProductVariation::firstOrCreate(
                    [
                        'product_id' => $prod->id,
                        'size_id' => $sz?->id,
                        'color_id' => $cl?->id,
                    ],
                    ['image' => $v['image']]
                );
            }

            // 8. Homepage Section Assignments
            $secMap = HomepageSection::pluck('id', 'key')->all();
            foreach ($data['homepage_section_products'] ?? [] as $hsp) {
                $secId = $secMap[$hsp['section_key']] ?? null;
                $prod = $prodMap[$hsp['barcode']] ?? null;
                if (!$secId || !$prod) continue;

                DB::table('homepage_section_products')->updateOrInsert(
                    ['homepage_section_id' => $secId, 'product_id' => $prod->id],
                    ['order' => $hsp['order'] ?? 0, 'updated_at' => now(), 'created_at' => now()]
                );
            }

            // 9. Coupons
            foreach ($data['coupons'] ?? [] as $cp) {
                Coupon::firstOrCreate(['code' => $cp['code']], $cp);
            }

            // 10. Product Reviews
            foreach ($data['reviews'] ?? [] as $rv) {
                $prod = $prodMap[$rv['barcode']] ?? null;
                if (!$prod) continue;
                ProductReview::firstOrCreate(
                    [
                        'product_id' => $prod->id,
                        'customer_phone' => $rv['customer_phone'],
                    ],
                    [
                        'customer_name' => $rv['customer_name'],
                        'rating' => $rv['rating'],
                        'comment' => $rv['comment'],
                        'is_verified' => $rv['is_verified'] ?? true,
                        'status' => $rv['status'] ?? 1,
                    ]
                );
            }

            // 11. Payroll Demo Data (Employees, Advance, Bonus, Deduction, Salary Update, Reverse, Ledger)
            $this->seedPayrollDemo($primaryBranch->id, $bankAccount?->id, $adminUserId);
        });

        Cache::flush();

        $this->command?->info('Demo data seeded successfully (Catalog, Banners, Child Categories, Variations, Coupons, Reviews & Payroll).');
        $this->command?->line('To remove all demo data later, run: <fg=yellow>php artisan demo:clear</>');
    }

    private function seedPayrollDemo(int $branchId, ?int $bankId, int $adminUserId): void
    {
        $depts = [];
        foreach (self::DEMO_DEPARTMENTS as $dName) {
            $depts[$dName] = Department::firstOrCreate(['name' => $dName], ['status' => 1]);
        }
        $desgs = [];
        foreach (self::DEMO_DESIGNATIONS as $dsName) {
            $desgs[$dsName] = Designation::firstOrCreate(['name' => $dsName], ['status' => 1]);
        }

        // Skip if demo employees already seeded (idempotent)
        if (Employee::whereIn('phone', self::DEMO_EMPLOYEE_PHONES)->exists()) {
            return;
        }

        $prevMonthDate = now()->subMonth();
        $prevMonth = (int) $prevMonthDate->month;
        $prevYear = (int) $prevMonthDate->year;
        $currMonth = (int) now()->month;
        $currYear = (int) now()->year;

        // Employee 1: Rafiqul Islam (Salary updated 20k -> 23k, Advance 5k taken, Last month paid with 2k adv adj, Current adv balance 3k)
        $emp1 = Employee::create([
            'branch_id' => $branchId,
            'department_id' => $depts['Demo Sales']->id,
            'designation_id' => $desgs['Store Manager']->id,
            'name' => 'Rafiqul Islam',
            'phone' => '01799000101',
            'email' => 'rafiqul.demo@realdream.local',
            'address' => '[DEMO] Dhanmondi, Dhaka',
            'gender' => 'Male',
            'joining_date' => now()->subMonths(8)->toDateString(),
            'date' => date('Y-m-d'),
            'salary' => 23000,
            'advance_payment' => 3000,
            'advance_balance' => 3000,
            'payment_date' => $prevMonthDate->endOfMonth()->toDateString(),
            'status' => 1,
            'created_by' => $adminUserId,
        ]);

        EmployeeSalaryHistory::create([
            'employee_id' => $emp1->id,
            'branch_id' => $branchId,
            'old_salary' => 0,
            'new_salary' => 20000,
            'effective_date' => now()->subMonths(8)->toDateString(),
            'reason' => '[DEMO] Initial salary on onboarding',
            'changed_by' => $adminUserId,
        ]);
        EmployeeSalaryHistory::create([
            'employee_id' => $emp1->id,
            'branch_id' => $branchId,
            'old_salary' => 20000,
            'new_salary' => 23000,
            'effective_date' => $prevMonthDate->startOfMonth()->toDateString(),
            'reason' => '[DEMO] Performance increment',
            'changed_by' => $adminUserId,
        ]);

        // Advance 5,000
        $advDate = $prevMonthDate->copy()->day(10)->toDateString();
        $advTx = $bankId ? Transaction::create([
            'transaction_type' => 'Employee Advance Payment', 'bank_id' => $bankId, 'date' => $advDate,
            'branch_id' => $branchId, 'employee_id' => $emp1->id, 'debit' => 5000, 'credit' => null, 'created_by' => $adminUserId,
        ]) : null;
        $advBtx = $bankId ? BankTransaction::create([
            'trans_type' => 'withdraw', 'pay_type' => 'emp_pay', 'date' => $advDate,
            'bank_id' => $bankId, 'branch_id' => $branchId, 'employee_id' => $emp1->id, 'amount' => 5000, 'created_by' => $adminUserId,
        ]) : null;
        EmployeeLedger::create([
            'employee_id' => $emp1->id, 'branch_id' => $branchId, 'reference_type' => 'advance', 'entry_type' => 'debit',
            'amount' => 5000, 'credit' => 0, 'debit' => 5000, 'advance_effect' => 5000, 'bank_id' => $bankId,
            'transaction_id' => $advTx?->id, 'bank_transaction_id' => $advBtx?->id,
            'month' => $prevMonth, 'year' => $prevYear, 'entry_date' => $advDate, 'status' => 1,
            'note' => '[DEMO] Advance salary issued', 'created_by' => $adminUserId,
        ]);
        EmployeeLedger::create([
            'employee_id' => $emp1->id, 'branch_id' => $branchId, 'reference_type' => 'salary_update', 'entry_type' => 'info',
            'amount' => 23000, 'credit' => 0, 'debit' => 0,
            'month' => $prevMonth, 'year' => $prevYear, 'entry_date' => $prevMonthDate->copy()->startOfMonth()->toDateString(),
            'status' => 1, 'note' => '[DEMO] Salary updated: TK 20,000.00 → TK 23,000.00 (Performance increment)',
            'created_by' => $adminUserId,
        ]);

        // Last month Paid Salary Sheet (23k gross + 2k bonus - 2k adv adj = 23k net paid)
        $payDate = $prevMonthDate->copy()->endOfMonth()->toDateString();
        $payTx = $bankId ? Transaction::create([
            'transaction_type' => 'Salary Payment', 'bank_id' => $bankId, 'date' => $payDate,
            'branch_id' => $branchId, 'employee_id' => $emp1->id, 'debit' => 23000, 'credit' => null, 'created_by' => $adminUserId,
        ]) : null;
        $payBtx = $bankId ? BankTransaction::create([
            'trans_type' => 'withdraw', 'pay_type' => 'emp_pay', 'date' => $payDate,
            'bank_id' => $bankId, 'branch_id' => $branchId, 'employee_id' => $emp1->id, 'amount' => 23000, 'created_by' => $adminUserId,
        ]) : null;
        $paidSheet = SalarySheet::create([
            'employee_id' => $emp1->id, 'branch_id' => $branchId, 'month' => $prevMonth, 'year' => $prevYear,
            'present_days' => 26, 'absent_days' => 0, 'late_days' => 1, 'leave_days' => 0,
            'gross_salary' => 23000, 'bonus' => 2000, 'deduction' => 0, 'advance_deduction' => 2000,
            'net_pay' => 23000, 'paid_amount' => 23000, 'status' => 1, 'payment_date' => $payDate,
            'bank_id' => $bankId, 'transaction_id' => $payTx?->id, 'bank_transaction_id' => $payBtx?->id,
            'note' => '[DEMO] Monthly payroll paid with partial advance adjustment', 'created_by' => $adminUserId,
        ]);
        EmployeeLedger::create([
            'employee_id' => $emp1->id, 'branch_id' => $branchId, 'salary_sheet_id' => $paidSheet->id,
            'reference_type' => 'salary_accrual', 'entry_type' => 'credit', 'amount' => 23000, 'credit' => 23000, 'debit' => 0,
            'month' => $prevMonth, 'year' => $prevYear, 'entry_date' => $payDate, 'status' => 1,
            'note' => '[DEMO] Monthly salary accrual', 'created_by' => $adminUserId,
        ]);
        EmployeeLedger::create([
            'employee_id' => $emp1->id, 'branch_id' => $branchId, 'salary_sheet_id' => $paidSheet->id,
            'reference_type' => 'bonus', 'entry_type' => 'credit', 'amount' => 2000, 'credit' => 2000, 'debit' => 0,
            'month' => $prevMonth, 'year' => $prevYear, 'entry_date' => $payDate, 'status' => 1,
            'note' => '[DEMO] Sales target bonus', 'created_by' => $adminUserId,
        ]);
        EmployeeLedger::create([
            'employee_id' => $emp1->id, 'branch_id' => $branchId, 'salary_sheet_id' => $paidSheet->id,
            'reference_type' => 'advance_adjustment', 'entry_type' => 'info', 'amount' => 2000, 'credit' => 0, 'debit' => 0,
            'advance_effect' => -2000, 'month' => $prevMonth, 'year' => $prevYear, 'entry_date' => $payDate, 'status' => 1,
            'note' => '[DEMO] Advance adjusted from salary', 'created_by' => $adminUserId,
        ]);
        EmployeeLedger::create([
            'employee_id' => $emp1->id, 'branch_id' => $branchId, 'salary_sheet_id' => $paidSheet->id,
            'reference_type' => 'salary_payment', 'entry_type' => 'debit', 'amount' => 23000, 'credit' => 0, 'debit' => 23000,
            'bank_id' => $bankId, 'transaction_id' => $payTx?->id, 'bank_transaction_id' => $payBtx?->id,
            'month' => $prevMonth, 'year' => $prevYear, 'entry_date' => $payDate, 'status' => 1,
            'note' => '[DEMO] Net salary paid', 'created_by' => $adminUserId,
        ]);
        EmployeePayments::create([
            'employee_id' => $emp1->id, 'date' => $payDate, 'branch_id' => $branchId,
            'month' => $prevMonthDate->copy()->startOfMonth()->toDateString(), 'payment_type' => 'Salary',
            'payment' => 23000, 'bank_id' => $bankId, 'payment_date' => $payDate,
            'note' => '[DEMO] Salary paid', 'created_by' => $adminUserId,
        ]);

        // Employee 2: Nusrat Jahan (Pending current month sheet + Bonus paid)
        $emp2 = Employee::create([
            'branch_id' => $branchId,
            'department_id' => $depts['Demo Accounts']->id,
            'designation_id' => $desgs['Accountant']->id,
            'name' => 'Nusrat Jahan',
            'phone' => '01799000102',
            'email' => 'nusrat.demo@realdream.local',
            'address' => '[DEMO] Mirpur, Dhaka',
            'gender' => 'Female',
            'joining_date' => now()->subMonths(5)->toDateString(),
            'date' => date('Y-m-d'),
            'salary' => 18000,
            'advance_payment' => 0,
            'advance_balance' => 0,
            'status' => 1,
            'created_by' => $adminUserId,
        ]);
        EmployeeSalaryHistory::create([
            'employee_id' => $emp2->id, 'branch_id' => $branchId, 'old_salary' => 0, 'new_salary' => 18000,
            'effective_date' => now()->subMonths(5)->toDateString(), 'reason' => '[DEMO] Initial salary', 'changed_by' => $adminUserId,
        ]);
        $bAward = EmployeeLedger::create([
            'employee_id' => $emp2->id, 'branch_id' => $branchId, 'reference_type' => 'bonus', 'entry_type' => 'credit',
            'amount' => 2500, 'credit' => 2500, 'debit' => 0, 'month' => $currMonth, 'year' => $currYear,
            'entry_date' => now()->toDateString(), 'status' => 1, 'note' => '[DEMO] Festival bonus', 'created_by' => $adminUserId,
        ]);
        $bTx = $bankId ? Transaction::create([
            'transaction_type' => 'Employee Bonus Payment', 'bank_id' => $bankId, 'date' => now()->toDateString(),
            'branch_id' => $branchId, 'employee_id' => $emp2->id, 'debit' => 2500, 'credit' => null, 'created_by' => $adminUserId,
        ]) : null;
        $bBtx = $bankId ? BankTransaction::create([
            'trans_type' => 'withdraw', 'pay_type' => 'emp_pay', 'date' => now()->toDateString(),
            'bank_id' => $bankId, 'branch_id' => $branchId, 'employee_id' => $emp2->id, 'amount' => 2500, 'created_by' => $adminUserId,
        ]) : null;
        EmployeeLedger::create([
            'employee_id' => $emp2->id, 'branch_id' => $branchId, 'reference_type' => 'bonus_payment', 'entry_type' => 'debit',
            'amount' => 2500, 'credit' => 0, 'debit' => 2500, 'bank_id' => $bankId,
            'transaction_id' => $bTx?->id, 'bank_transaction_id' => $bBtx?->id, 'reversed_entry_id' => $bAward->id,
            'month' => $currMonth, 'year' => $currYear, 'entry_date' => now()->toDateString(), 'status' => 1,
            'note' => '[DEMO] Bonus paid: Festival bonus', 'created_by' => $adminUserId,
        ]);
        SalarySheet::create([
            'employee_id' => $emp2->id, 'branch_id' => $branchId, 'month' => $currMonth, 'year' => $currYear,
            'present_days' => 20, 'absent_days' => 1, 'late_days' => 0, 'leave_days' => 1,
            'gross_salary' => 18000, 'bonus' => 0, 'deduction' => 0, 'advance_deduction' => 0,
            'net_pay' => 18000, 'paid_amount' => 0, 'status' => 0,
            'note' => '[DEMO] Pending salary sheet ready for testing', 'created_by' => $adminUserId,
        ]);

        // Employee 3: Tanvir Ahmed (Reversed bonus example + Deduction + Pending sheet)
        $emp3 = Employee::create([
            'branch_id' => $branchId,
            'department_id' => $depts['Demo Operations']->id,
            'designation_id' => $desgs['Sales Executive']->id,
            'name' => 'Tanvir Ahmed',
            'phone' => '01799000103',
            'email' => 'tanvir.demo@realdream.local',
            'address' => '[DEMO] Uttara, Dhaka',
            'gender' => 'Male',
            'joining_date' => now()->subMonths(3)->toDateString(),
            'date' => date('Y-m-d'),
            'salary' => 15000,
            'advance_payment' => 0,
            'advance_balance' => 0,
            'status' => 1,
            'created_by' => $adminUserId,
        ]);
        EmployeeSalaryHistory::create([
            'employee_id' => $emp3->id, 'branch_id' => $branchId, 'old_salary' => 0, 'new_salary' => 15000,
            'effective_date' => now()->subMonths(3)->toDateString(), 'reason' => '[DEMO] Initial salary', 'changed_by' => $adminUserId,
        ]);
        $revAward = EmployeeLedger::create([
            'employee_id' => $emp3->id, 'branch_id' => $branchId, 'reference_type' => 'bonus', 'entry_type' => 'credit',
            'amount' => 1500, 'credit' => 1500, 'debit' => 0, 'month' => $currMonth, 'year' => $currYear,
            'entry_date' => now()->subDays(2)->toDateString(), 'status' => 2,
            'reversed_by' => $adminUserId, 'reversed_at' => now()->subDay(), 'reverse_reason' => '[DEMO] Duplicate entry reversed',
            'note' => '[DEMO] Wrong bonus entry', 'created_by' => $adminUserId,
        ]);
        EmployeeLedger::create([
            'employee_id' => $emp3->id, 'branch_id' => $branchId, 'reference_type' => 'reverse', 'entry_type' => 'info',
            'amount' => 1500, 'credit' => 0, 'debit' => 0, 'reversed_entry_id' => $revAward->id,
            'month' => $currMonth, 'year' => $currYear, 'entry_date' => now()->subDay()->toDateString(), 'status' => 1,
            'note' => '[DEMO] REVERSED Bonus Awarded (TK 1,500.00). Reason: Duplicate entry reversed',
            'created_by' => $adminUserId,
        ]);
        EmployeeLedger::create([
            'employee_id' => $emp3->id, 'branch_id' => $branchId, 'reference_type' => 'deduction', 'entry_type' => 'debit',
            'amount' => 500, 'credit' => 0, 'debit' => 500, 'month' => $currMonth, 'year' => $currYear,
            'entry_date' => now()->toDateString(), 'status' => 1, 'note' => '[DEMO] Late attendance deduction', 'created_by' => $adminUserId,
        ]);
        SalarySheet::create([
            'employee_id' => $emp3->id, 'branch_id' => $branchId, 'month' => $currMonth, 'year' => $currYear,
            'present_days' => 18, 'absent_days' => 2, 'late_days' => 3, 'leave_days' => 0,
            'gross_salary' => 15000, 'bonus' => 0, 'deduction' => 500, 'advance_deduction' => 0,
            'net_pay' => 14500, 'paid_amount' => 0, 'status' => 0,
            'note' => '[DEMO] Pending sheet with deduction', 'created_by' => $adminUserId,
        ]);
    }
}
