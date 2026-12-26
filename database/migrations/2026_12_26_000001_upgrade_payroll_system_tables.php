<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('employees') && !Schema::hasColumn('employees', 'advance_balance')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->decimal('advance_balance', 12, 2)->default(0)->after('advance_payment');
            });
        }

        if (Schema::hasTable('salary_sheets')) {
            Schema::table('salary_sheets', function (Blueprint $table) {
                if (!Schema::hasColumn('salary_sheets', 'advance_deduction')) {
                    $table->decimal('advance_deduction', 12, 2)->default(0)->after('deduction');
                }
                if (!Schema::hasColumn('salary_sheets', 'paid_amount')) {
                    $table->decimal('paid_amount', 12, 2)->default(0)->after('net_pay');
                }
                if (!Schema::hasColumn('salary_sheets', 'note')) {
                    $table->text('note')->nullable()->after('bank_id');
                }
                if (!Schema::hasColumn('salary_sheets', 'transaction_id')) {
                    $table->unsignedBigInteger('transaction_id')->nullable()->after('note');
                }
                if (!Schema::hasColumn('salary_sheets', 'bank_transaction_id')) {
                    $table->unsignedBigInteger('bank_transaction_id')->nullable()->after('transaction_id');
                }
                if (!Schema::hasColumn('salary_sheets', 'reversed_at')) {
                    $table->timestamp('reversed_at')->nullable()->after('bank_transaction_id');
                }
                if (!Schema::hasColumn('salary_sheets', 'reversed_by')) {
                    $table->unsignedBigInteger('reversed_by')->nullable()->after('reversed_at');
                }
                if (!Schema::hasColumn('salary_sheets', 'reverse_reason')) {
                    $table->string('reverse_reason', 500)->nullable()->after('reversed_by');
                }
            });
        }

        if (!Schema::hasTable('employee_salary_histories')) {
            Schema::create('employee_salary_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id')->index();
                $table->unsignedBigInteger('branch_id')->nullable()->index();
                $table->decimal('old_salary', 12, 2)->default(0);
                $table->decimal('new_salary', 12, 2)->default(0);
                $table->date('effective_date');
                $table->string('reason', 500)->nullable();
                $table->unsignedBigInteger('changed_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('employee_ledgers')) {
            Schema::create('employee_ledgers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id')->index();
                $table->unsignedBigInteger('branch_id')->nullable()->index();
                $table->unsignedBigInteger('salary_sheet_id')->nullable()->index();
                $table->string('reference_type', 40)->index(); // advance, advance_adjustment, bonus, bonus_payment, deduction, salary_accrual, salary_payment, salary_update, reverse
                $table->enum('entry_type', ['credit', 'debit', 'info'])->default('info');
                $table->decimal('amount', 12, 2)->default(0);
                $table->decimal('credit', 12, 2)->default(0);
                $table->decimal('debit', 12, 2)->default(0);
                $table->decimal('advance_effect', 12, 2)->default(0);
                $table->unsignedBigInteger('bank_id')->nullable();
                $table->unsignedBigInteger('transaction_id')->nullable();
                $table->unsignedBigInteger('bank_transaction_id')->nullable();
                $table->unsignedTinyInteger('month')->nullable();
                $table->unsignedSmallInteger('year')->nullable();
                $table->date('entry_date');
                $table->tinyInteger('status')->default(1)->comment('1=Active, 2=Reversed');
                $table->unsignedBigInteger('reversed_entry_id')->nullable()->index();
                $table->unsignedBigInteger('reversed_by')->nullable();
                $table->timestamp('reversed_at')->nullable();
                $table->string('reverse_reason', 500)->nullable();
                $table->text('note')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_ledgers');
        Schema::dropIfExists('employee_salary_histories');
        if (Schema::hasTable('salary_sheets')) {
            Schema::table('salary_sheets', function (Blueprint $table) {
                foreach (['advance_deduction', 'paid_amount', 'note', 'transaction_id', 'bank_transaction_id', 'reversed_at', 'reversed_by', 'reverse_reason'] as $col) {
                    if (Schema::hasColumn('salary_sheets', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
        if (Schema::hasTable('employees') && Schema::hasColumn('employees', 'advance_balance')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('advance_balance');
            });
        }
    }
};
