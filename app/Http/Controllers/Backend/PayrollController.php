<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\EmployeeLedger;
use App\Models\EmployeePayments;
use App\Models\EmployeeSalaryHistory;
use App\Models\SalarySheet;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    // Salary Sheet List
    public function index(Request $request)
    {
        $query = SalarySheet::with(['employee', 'branch', 'bank', 'reverser'])->orderBy('id', 'DESC');

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->filled('status') && in_array((string) $request->status, ['0', '1', '2'], true)) {
            $query->where('status', (int) $request->status);
        }

        $salary_sheets = $query->paginate(20)->withQueryString();
        $branches = Branch::orderBy('id', 'asc')->get();
        $bank_accounts = BankAccount::where('status', 1)->orderBy('id', 'desc')->get();

        return view('backend.pages.payroll.salary_sheet.index', compact('salary_sheets', 'branches', 'bank_accounts'));
    }

    // Generate Salary Sheet View
    public function create()
    {
        $branches = Branch::orderBy('id', 'asc')->get();
        $years = range(date('Y') - 1, date('Y') + 1);
        $months = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
        ];
        return view('backend.pages.payroll.salary_sheet.create', compact('branches', 'years', 'months'));
    }

    // Process Salary Generation
    public function generate(Request $request)
    {
        $request->validate([
            'branch_id' => 'required',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
        ]);

        $branch_id = (int) $request->branch_id;
        $month = (int) $request->month;
        $year = (int) $request->year;

        $employees = Employee::where('branch_id', $branch_id)->where('status', 1)->get();
        if ($employees->isEmpty()) {
            session()->flash('error', __('No active employees found in this branch'));
            return back();
        }

        $autoDeductAdvance = $request->boolean('auto_deduct_advance', true);
        $createdCount = 0;
        DB::transaction(function () use ($employees, $branch_id, $month, $year, $autoDeductAdvance, &$createdCount) {
            foreach ($employees as $employee) {
                $exists = SalarySheet::where('employee_id', $employee->id)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->exists();
                if ($exists) {
                    continue;
                }

                $absent_days = Attendance::where('employee_id', $employee->id)
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->where('status', 'Absent')
                    ->count();

                $present_days = Attendance::where('employee_id', $employee->id)
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->where('status', 'Present')
                    ->count();

                $late_days = Attendance::where('employee_id', $employee->id)
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->where('status', 'Late')
                    ->count();

                $gross = round((float) $employee->salary, 2);
                $advBalance = round(max(0, (float) $employee->advance_balance), 2);
                $suggestedAdvanceDeduct = $autoDeductAdvance
                    ? min($advBalance, $gross)
                    : 0;
                $netPay = round(max(0, $gross - $suggestedAdvanceDeduct), 2);

                SalarySheet::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $branch_id,
                    'month' => $month,
                    'year' => $year,
                    'absent_days' => $absent_days,
                    'present_days' => $present_days,
                    'late_days' => $late_days,
                    'gross_salary' => $gross,
                    'advance_deduction' => $suggestedAdvanceDeduct,
                    'net_pay' => $netPay,
                    'status' => 0,
                    'created_by' => auth()->id(),
                ]);
                $createdCount++;
            }
        });

        if ($createdCount === 0) {
            session()->flash('error', __('Salary sheet already generated for all active employees in this month and branch'));
            return back();
        }

        session()->flash('success', __("Salary sheet generated for {$createdCount} employee(s). Review Advance Deduction / Bonus before paying."));
        return redirect()->route('payroll.salary-sheet.index', ['month' => $month, 'year' => $year, 'branch_id' => $branch_id]);
    }

    // Update Sheet (Attendance, Overtime, Bonus, Deduction, Advance Deduction)
    public function update(Request $request, $id)
    {
        $sheet = SalarySheet::with('employee')->findOrFail($id);
        if ((int) $sheet->status === 1) {
            session()->flash('error', __('Cannot edit a paid salary sheet. Reverse the payment first.'));
            return back();
        }

        $gross = round(max(0, (float) ($request->gross_salary ?? $sheet->gross_salary)), 2);
        $otHours = round(max(0, (float) ($request->overtime_hours ?? 0)), 2);
        $otRate = round(max(0, (float) ($request->overtime_rate ?? 0)), 2);
        $otAmount = $request->filled('overtime_amount') && (float) $request->overtime_amount > 0
            ? round((float) $request->overtime_amount, 2)
            : round($otHours * $otRate, 2);

        $bonus = round(max(0, (float) ($request->bonus ?? 0)), 2);
        $deduction = round(max(0, (float) ($request->deduction ?? 0)), 2);

        $maxAdvance = $sheet->employee ? round(max(0, (float) $sheet->employee->advance_balance), 2) : 0;
        $advanceDeduction = round(min(max(0, (float) ($request->advance_deduction ?? 0)), $maxAdvance), 2);

        $netPay = round(max(0, $gross + $otAmount + $bonus - $deduction - $advanceDeduction), 2);

        $sheet->update([
            'present_days' => (int) ($request->present_days ?? $sheet->present_days),
            'absent_days' => (int) ($request->absent_days ?? $sheet->absent_days),
            'late_days' => (int) ($request->late_days ?? $sheet->late_days),
            'leave_days' => (int) ($request->leave_days ?? $sheet->leave_days),
            'gross_salary' => $gross,
            'overtime_hours' => $otHours,
            'overtime_rate' => $otRate,
            'overtime_amount' => $otAmount,
            'bonus' => $bonus,
            'deduction' => $deduction,
            'advance_deduction' => $advanceDeduction,
            'net_pay' => $netPay,
            'note' => $request->note,
        ]);

        session()->flash('success', __('Salary sheet updated. Net Pay: ') . number_format($netPay, 2));
        return back();
    }

    // Pay Salary Sheet (Double-Entry Ledger + Bank + Advance Adjustment)
    public function pay(Request $request, $id)
    {
        $request->validate([
            'bank_id' => 'required|exists:bank_accounts,id',
            'payment_date' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $sheet = SalarySheet::with('employee')->lockForUpdate()->findOrFail($id);
            if ((int) $sheet->status === 1) {
                DB::rollBack();
                session()->flash('error', __('Salary already paid'));
                return back();
            }

            $employee = Employee::lockForUpdate()->findOrFail($sheet->employee_id);
            $advanceBalance = round(max(0, (float) $employee->advance_balance), 2);
            $advanceDeduct = round(min(max(0, (float) $sheet->advance_deduction), $advanceBalance), 2);

            $grossPlusOt = round((float) $sheet->gross_salary + (float) $sheet->overtime_amount, 2);
            $bonus = round(max(0, (float) $sheet->bonus), 2);
            $deduction = round(max(0, (float) $sheet->deduction), 2);
            $netPay = round(max(0, $grossPlusOt + $bonus - $deduction - $advanceDeduct), 2);

            $txId = null;
            $bankTxId = null;
            if ($netPay > 0) {
                $tx = Transaction::create([
                    'transaction_type' => 'Salary Payment',
                    'bank_id' => $request->bank_id,
                    'date' => $request->payment_date,
                    'branch_id' => $sheet->branch_id,
                    'employee_id' => $sheet->employee_id,
                    'debit' => $netPay,
                    'credit' => null,
                    'created_by' => auth()->id(),
                ]);
                $txId = $tx->id;

                $btx = BankTransaction::create([
                    'trans_type' => 'withdraw',
                    'pay_type' => 'emp_pay',
                    'date' => $request->payment_date,
                    'bank_id' => $request->bank_id,
                    'branch_id' => $sheet->branch_id,
                    'employee_id' => $sheet->employee_id,
                    'amount' => $netPay,
                    'created_by' => auth()->id(),
                ]);
                $bankTxId = $btx->id;
            }

            $monthLabel = date('F', mktime(0, 0, 0, $sheet->month, 1)) . ' ' . $sheet->year;

            // 1. Monthly Salary Accrual (Credit)
            EmployeeLedger::create([
                'employee_id' => $employee->id,
                'branch_id' => $sheet->branch_id,
                'salary_sheet_id' => $sheet->id,
                'reference_type' => 'salary_accrual',
                'entry_type' => 'credit',
                'amount' => $grossPlusOt,
                'credit' => $grossPlusOt,
                'debit' => 0,
                'month' => $sheet->month,
                'year' => $sheet->year,
                'entry_date' => $request->payment_date,
                'status' => 1,
                'note' => "Salary for {$monthLabel}" . ($sheet->overtime_amount > 0 ? " (incl. OT " . number_format($sheet->overtime_amount, 2) . ")" : ''),
                'created_by' => auth()->id(),
            ]);

            // 2. Bonus (Credit)
            if ($bonus > 0) {
                EmployeeLedger::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $sheet->branch_id,
                    'salary_sheet_id' => $sheet->id,
                    'reference_type' => 'bonus',
                    'entry_type' => 'credit',
                    'amount' => $bonus,
                    'credit' => $bonus,
                    'debit' => 0,
                    'month' => $sheet->month,
                    'year' => $sheet->year,
                    'entry_date' => $request->payment_date,
                    'status' => 1,
                    'note' => "Payroll bonus for {$monthLabel}",
                    'created_by' => auth()->id(),
                ]);
            }

            // 3. Deduction (Debit)
            if ($deduction > 0) {
                EmployeeLedger::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $sheet->branch_id,
                    'salary_sheet_id' => $sheet->id,
                    'reference_type' => 'deduction',
                    'entry_type' => 'debit',
                    'amount' => $deduction,
                    'credit' => 0,
                    'debit' => $deduction,
                    'month' => $sheet->month,
                    'year' => $sheet->year,
                    'entry_date' => $request->payment_date,
                    'status' => 1,
                    'note' => "Payroll deduction for {$monthLabel}",
                    'created_by' => auth()->id(),
                ]);
            }

            // 4. Advance Adjustment (reduces advance_balance ONLY — cash was already debited when advance was issued)
            if ($advanceDeduct > 0) {
                EmployeeLedger::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $sheet->branch_id,
                    'salary_sheet_id' => $sheet->id,
                    'reference_type' => 'advance_adjustment',
                    'entry_type' => 'info',
                    'amount' => $advanceDeduct,
                    'credit' => 0,
                    'debit' => 0,
                    'advance_effect' => -$advanceDeduct,
                    'month' => $sheet->month,
                    'year' => $sheet->year,
                    'entry_date' => $request->payment_date,
                    'status' => 1,
                    'note' => "Advance adjusted from {$monthLabel} salary",
                    'created_by' => auth()->id(),
                ]);

                $employee->advance_balance = round(max(0, $advanceBalance - $advanceDeduct), 2);
                $employee->advance_payment = $employee->advance_balance;
            }

            // 5. Net Salary Cash/Bank Payment (Debit)
            if ($netPay > 0) {
                EmployeeLedger::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $sheet->branch_id,
                    'salary_sheet_id' => $sheet->id,
                    'reference_type' => 'salary_payment',
                    'entry_type' => 'debit',
                    'amount' => $netPay,
                    'credit' => 0,
                    'debit' => $netPay,
                    'bank_id' => $request->bank_id,
                    'transaction_id' => $txId,
                    'bank_transaction_id' => $bankTxId,
                    'month' => $sheet->month,
                    'year' => $sheet->year,
                    'entry_date' => $request->payment_date,
                    'status' => 1,
                    'note' => trim("Salary paid for {$monthLabel}. " . ($request->note ?? '')),
                    'created_by' => auth()->id(),
                ]);

                EmployeePayments::create([
                    'employee_id' => $employee->id,
                    'date' => date('Y-m-d'),
                    'branch_id' => $sheet->branch_id,
                    'month' => Carbon::createFromDate($sheet->year, $sheet->month, 1)->toDateString(),
                    'payment_type' => 'Salary',
                    'payment' => $netPay,
                    'bank_id' => $request->bank_id,
                    'payment_date' => $request->payment_date,
                    'created_by' => auth()->id(),
                    'note' => "Salary Sheet #{$sheet->id} ({$monthLabel})" . ($advanceDeduct > 0 ? " | Adv Adj: {$advanceDeduct}" : ''),
                ]);
            }

            $employee->payment_date = $request->payment_date;
            $employee->save();

            $sheet->update([
                'advance_deduction' => $advanceDeduct,
                'net_pay' => $netPay,
                'paid_amount' => $netPay,
                'status' => 1,
                'payment_date' => $request->payment_date,
                'bank_id' => $request->bank_id,
                'transaction_id' => $txId,
                'bank_transaction_id' => $bankTxId,
                'note' => $request->note ?? $sheet->note,
            ]);

            DB::commit();
            if (function_exists('logActivity')) {
                logActivity('Pay Salary', "Paid salary TK {$netPay} to {$employee->name} for {$monthLabel}", $sheet);
            }
            session()->flash('success', __('Salary paid successfully! Advance adjusted & Ledger updated.'));
        } catch (\Throwable $e) {
            DB::rollBack();
            session()->flash('error', __('Payment failed: ') . $e->getMessage());
        }

        return back();
    }

    // Reverse Paid Salary Sheet (restores Bank Balance & Advance Balance, re-opens sheet to Pending)
    public function reverse(Request $request, $id)
    {
        $request->validate([
            'reverse_reason' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $sheet = SalarySheet::with('employee')->lockForUpdate()->findOrFail($id);
            if ((int) $sheet->status !== 1) {
                DB::rollBack();
                session()->flash('error', __('Only paid salary sheets can be reversed.'));
                return back();
            }

            $employee = Employee::lockForUpdate()->findOrFail($sheet->employee_id);
            $monthLabel = date('F', mktime(0, 0, 0, $sheet->month, 1)) . ' ' . $sheet->year;
            $reason = trim($request->reverse_reason);
            $paidAmt = round((float) ($sheet->paid_amount > 0 ? $sheet->paid_amount : $sheet->net_pay), 2);
            $advRestored = round((float) $sheet->advance_deduction, 2);

            // Compensating Bank Deposit & Transaction Credit so bank balance is restored accurately
            if ($paidAmt > 0 && $sheet->bank_id) {
                Transaction::create([
                    'transaction_type' => 'Salary Payment Reversed',
                    'bank_id' => $sheet->bank_id,
                    'date' => date('Y-m-d'),
                    'branch_id' => $sheet->branch_id,
                    'employee_id' => $sheet->employee_id,
                    'debit' => null,
                    'credit' => $paidAmt,
                    'created_by' => auth()->id(),
                ]);

                BankTransaction::create([
                    'trans_type' => 'deposit',
                    'pay_type' => 'emp_pay_reverse',
                    'date' => date('Y-m-d'),
                    'bank_id' => $sheet->bank_id,
                    'branch_id' => $sheet->branch_id,
                    'employee_id' => $sheet->employee_id,
                    'amount' => $paidAmt,
                    'created_by' => auth()->id(),
                ]);
            }

            // Restore employee advance balance
            if ($advRestored > 0) {
                $employee->advance_balance = round((float) $employee->advance_balance + $advRestored, 2);
                $employee->advance_payment = $employee->advance_balance;
                $employee->save();
            }

            // Mark all active ledger entries for this salary sheet as Reversed (status=2)
            $sheetEntries = EmployeeLedger::where('salary_sheet_id', $sheet->id)->where('status', 1)->get();
            foreach ($sheetEntries as $entry) {
                $entry->update([
                    'status' => 2,
                    'reversed_by' => auth()->id(),
                    'reversed_at' => now(),
                    'reverse_reason' => $reason,
                ]);
            }

            // Record clear Reversal Audit entry in EmployeeLedger (zero balance impact because original entries are voided)
            EmployeeLedger::create([
                'employee_id' => $employee->id,
                'branch_id' => $sheet->branch_id,
                'salary_sheet_id' => $sheet->id,
                'reference_type' => 'reverse',
                'entry_type' => 'info',
                'amount' => $paidAmt,
                'credit' => 0,
                'debit' => 0,
                'advance_effect' => 0,
                'month' => $sheet->month,
                'year' => $sheet->year,
                'entry_date' => date('Y-m-d'),
                'status' => 1,
                'note' => "REVERSED Salary for {$monthLabel} (Cash restored: TK " . number_format($paidAmt, 2)
                    . ($advRestored > 0 ? ", Advance restored: TK " . number_format($advRestored, 2) : '')
                    . "). Reason: {$reason}",
                'created_by' => auth()->id(),
            ]);

            // Re-open salary sheet to Pending so client can adjust and re-pay accurately
            $sheet->update([
                'status' => 0,
                'paid_amount' => 0,
                'payment_date' => null,
                'bank_id' => null,
                'transaction_id' => null,
                'bank_transaction_id' => null,
                'reversed_at' => now(),
                'reversed_by' => auth()->id(),
                'reverse_reason' => $reason,
            ]);

            DB::commit();
            if (function_exists('logActivity')) {
                logActivity('Reverse Salary', "Reversed salary payment for {$employee->name} ({$monthLabel}). Reason: {$reason}", $sheet);
            }
            session()->flash('success', __('Salary payment reversed! Bank & advance balances restored. You can now adjust and re-pay.'));
        } catch (\Throwable $e) {
            DB::rollBack();
            session()->flash('error', __('Reverse failed: ') . $e->getMessage());
        }

        return back();
    }

    // Printable Payslip
    public function payslip($id)
    {
        $sheet = SalarySheet::with(['employee.department', 'employee.designation', 'branch', 'bank', 'reverser'])->findOrFail($id);
        return view('backend.pages.payroll.salary_sheet.payslip', compact('sheet'));
    }

    // Payroll Operations Hub: Advance, Bonus, Deduction, Salary Update & Full History
    public function manage(Request $request)
    {
        $employees = Employee::with(['branch', 'department', 'designation'])->orderBy('name')->get();
        $bank_accounts = BankAccount::where('status', 1)->orderBy('id', 'desc')->get();

        $historyQuery = EmployeeLedger::with(['employee', 'branch', 'bank', 'creator', 'reverser'])
            ->latest('entry_date')
            ->latest('id');

        if ($request->filled('employee_id')) {
            $historyQuery->where('employee_id', $request->employee_id);
        }
        if ($request->filled('reference_type')) {
            $historyQuery->where('reference_type', $request->reference_type);
        }
        if ($request->filled('status') && in_array((string) $request->status, ['1', '2'], true)) {
            $historyQuery->where('status', (int) $request->status);
        }

        $histories = $historyQuery->paginate(25)->withQueryString();

        return view('backend.pages.payroll.manage', compact('employees', 'bank_accounts', 'histories'));
    }

    // Give Advance Salary
    public function storeAdvance(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:1',
            'entry_date' => 'required|date',
            'bank_id' => 'required|exists:bank_accounts,id',
            'note' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($data) {
            $employee = Employee::lockForUpdate()->findOrFail($data['employee_id']);
            $amount = round((float) $data['amount'], 2);
            $dt = Carbon::parse($data['entry_date']);

            $tx = Transaction::create([
                'transaction_type' => 'Employee Advance Payment',
                'bank_id' => $data['bank_id'],
                'date' => $data['entry_date'],
                'branch_id' => $employee->branch_id,
                'employee_id' => $employee->id,
                'debit' => $amount,
                'credit' => null,
                'created_by' => auth()->id(),
            ]);

            $btx = BankTransaction::create([
                'trans_type' => 'withdraw',
                'pay_type' => 'emp_pay',
                'date' => $data['entry_date'],
                'bank_id' => $data['bank_id'],
                'branch_id' => $employee->branch_id,
                'employee_id' => $employee->id,
                'amount' => $amount,
                'created_by' => auth()->id(),
            ]);

            $employee->advance_balance = round(max(0, (float) $employee->advance_balance) + $amount, 2);
            $employee->advance_payment = $employee->advance_balance;
            $employee->payment_date = $data['entry_date'];
            $employee->save();

            EmployeeLedger::create([
                'employee_id' => $employee->id,
                'branch_id' => $employee->branch_id,
                'reference_type' => 'advance',
                'entry_type' => 'debit',
                'amount' => $amount,
                'credit' => 0,
                'debit' => $amount,
                'advance_effect' => $amount,
                'bank_id' => $data['bank_id'],
                'transaction_id' => $tx->id,
                'bank_transaction_id' => $btx->id,
                'month' => $dt->month,
                'year' => $dt->year,
                'entry_date' => $data['entry_date'],
                'status' => 1,
                'note' => trim($data['note'] ?? 'Advance salary issued'),
                'created_by' => auth()->id(),
            ]);

            EmployeePayments::create([
                'employee_id' => $employee->id,
                'date' => date('Y-m-d'),
                'branch_id' => $employee->branch_id,
                'month' => $dt->copy()->startOfMonth()->toDateString(),
                'payment_type' => 'Advance',
                'payment' => $amount,
                'bank_id' => $data['bank_id'],
                'payment_date' => $data['entry_date'],
                'created_by' => auth()->id(),
                'note' => $data['note'] ?? 'Advance salary issued',
            ]);
        });

        session()->flash('success', __('Advance salary issued & added to employee ledger!'));
        return back();
    }

    // Give Bonus (Instant Paid OR Add to Payable)
    public function storeBonus(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:1',
            'entry_date' => 'required|date',
            'pay_now' => 'nullable|in:0,1',
            'bank_id' => 'required_if:pay_now,1|nullable|exists:bank_accounts,id',
            'note' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($data) {
            $employee = Employee::findOrFail($data['employee_id']);
            $amount = round((float) $data['amount'], 2);
            $dt = Carbon::parse($data['entry_date']);
            $payNow = ($data['pay_now'] ?? '1') === '1';
            $noteText = trim($data['note'] ?? 'Bonus awarded');

            // 1. Bonus Awarded (Credit)
            $awardEntry = EmployeeLedger::create([
                'employee_id' => $employee->id,
                'branch_id' => $employee->branch_id,
                'reference_type' => 'bonus',
                'entry_type' => 'credit',
                'amount' => $amount,
                'credit' => $amount,
                'debit' => 0,
                'month' => $dt->month,
                'year' => $dt->year,
                'entry_date' => $data['entry_date'],
                'status' => 1,
                'note' => $noteText,
                'created_by' => auth()->id(),
            ]);

            // 2. If paid immediately from bank, also record Bonus Payment (Debit) + Bank Tx
            if ($payNow && !empty($data['bank_id'])) {
                $tx = Transaction::create([
                    'transaction_type' => 'Employee Bonus Payment',
                    'bank_id' => $data['bank_id'],
                    'date' => $data['entry_date'],
                    'branch_id' => $employee->branch_id,
                    'employee_id' => $employee->id,
                    'debit' => $amount,
                    'credit' => null,
                    'created_by' => auth()->id(),
                ]);

                $btx = BankTransaction::create([
                    'trans_type' => 'withdraw',
                    'pay_type' => 'emp_pay',
                    'date' => $data['entry_date'],
                    'bank_id' => $data['bank_id'],
                    'branch_id' => $employee->branch_id,
                    'employee_id' => $employee->id,
                    'amount' => $amount,
                    'created_by' => auth()->id(),
                ]);

                EmployeeLedger::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $employee->branch_id,
                    'reference_type' => 'bonus_payment',
                    'entry_type' => 'debit',
                    'amount' => $amount,
                    'credit' => 0,
                    'debit' => $amount,
                    'bank_id' => $data['bank_id'],
                    'transaction_id' => $tx->id,
                    'bank_transaction_id' => $btx->id,
                    'reversed_entry_id' => $awardEntry->id, // paired link so reversing bonus_payment also voids award cleanly
                    'month' => $dt->month,
                    'year' => $dt->year,
                    'entry_date' => $data['entry_date'],
                    'status' => 1,
                    'note' => "Bonus paid: {$noteText}",
                    'created_by' => auth()->id(),
                ]);

                EmployeePayments::create([
                    'employee_id' => $employee->id,
                    'date' => date('Y-m-d'),
                    'branch_id' => $employee->branch_id,
                    'month' => $dt->copy()->startOfMonth()->toDateString(),
                    'payment_type' => 'Bonus',
                    'payment' => $amount,
                    'bank_id' => $data['bank_id'],
                    'payment_date' => $data['entry_date'],
                    'created_by' => auth()->id(),
                    'note' => $noteText,
                ]);
            }
        });

        session()->flash('success', __('Bonus recorded & updated in employee ledger!'));
        return back();
    }

    // Record Standalone Deduction
    public function storeDeduction(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:1',
            'entry_date' => 'required|date',
            'note' => 'required|string|max:500',
        ]);

        $employee = Employee::findOrFail($data['employee_id']);
        $amount = round((float) $data['amount'], 2);
        $dt = Carbon::parse($data['entry_date']);

        EmployeeLedger::create([
            'employee_id' => $employee->id,
            'branch_id' => $employee->branch_id,
            'reference_type' => 'deduction',
            'entry_type' => 'debit',
            'amount' => $amount,
            'credit' => 0,
            'debit' => $amount,
            'month' => $dt->month,
            'year' => $dt->year,
            'entry_date' => $data['entry_date'],
            'status' => 1,
            'note' => trim($data['note']),
            'created_by' => auth()->id(),
        ]);

        session()->flash('success', __('Deduction recorded in employee ledger!'));
        return back();
    }

    // Update Employee Salary with Full History
    public function updateSalary(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'new_salary' => 'required|numeric|min:0',
            'effective_date' => 'required|date',
            'reason' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($data) {
            $employee = Employee::lockForUpdate()->findOrFail($data['employee_id']);
            $oldSalary = round((float) $employee->salary, 2);
            $newSalary = round((float) $data['new_salary'], 2);
            $dt = Carbon::parse($data['effective_date']);
            $reason = trim($data['reason'] ?? 'Salary updated');

            EmployeeSalaryHistory::create([
                'employee_id' => $employee->id,
                'branch_id' => $employee->branch_id,
                'old_salary' => $oldSalary,
                'new_salary' => $newSalary,
                'effective_date' => $data['effective_date'],
                'reason' => $reason,
                'changed_by' => auth()->id(),
            ]);

            $employee->salary = $newSalary;
            $employee->save();

            EmployeeLedger::create([
                'employee_id' => $employee->id,
                'branch_id' => $employee->branch_id,
                'reference_type' => 'salary_update',
                'entry_type' => 'info',
                'amount' => $newSalary,
                'credit' => 0,
                'debit' => 0,
                'month' => $dt->month,
                'year' => $dt->year,
                'entry_date' => $data['effective_date'],
                'status' => 1,
                'note' => "Salary updated: TK " . number_format($oldSalary, 2) . " → TK " . number_format($newSalary, 2) . " ({$reason})",
                'created_by' => auth()->id(),
            ]);
        });

        session()->flash('success', __('Employee salary updated & saved to history!'));
        return back();
    }

    // Reverse a Standalone Advance / Bonus / Bonus Payment / Deduction Ledger Entry
    public function reverseLedger(Request $request, $id)
    {
        $request->validate([
            'reverse_reason' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $entry = EmployeeLedger::lockForUpdate()->findOrFail($id);
            if (!$entry->canReverse()) {
                DB::rollBack();
                session()->flash('error', __('This ledger entry cannot be reversed directly (use Salary Sheet Reverse for payroll sheets).'));
                return back();
            }

            $employee = Employee::lockForUpdate()->findOrFail($entry->employee_id);
            $reason = trim($request->reverse_reason);

            // Restore bank balance if this entry withdrew cash from bank
            if ($entry->bank_id && $entry->debit > 0 && in_array($entry->reference_type, ['advance', 'bonus_payment'], true)) {
                Transaction::create([
                    'transaction_type' => $entry->reference_label . ' Reversed',
                    'bank_id' => $entry->bank_id,
                    'date' => date('Y-m-d'),
                    'branch_id' => $entry->branch_id,
                    'employee_id' => $entry->employee_id,
                    'debit' => null,
                    'credit' => $entry->amount,
                    'created_by' => auth()->id(),
                ]);

                BankTransaction::create([
                    'trans_type' => 'deposit',
                    'pay_type' => 'emp_pay_reverse',
                    'date' => date('Y-m-d'),
                    'bank_id' => $entry->bank_id,
                    'branch_id' => $entry->branch_id,
                    'employee_id' => $entry->employee_id,
                    'amount' => $entry->amount,
                    'created_by' => auth()->id(),
                ]);
            }

            // Restore advance balance if reversing an Advance entry
            if ($entry->reference_type === 'advance') {
                $employee->advance_balance = round(max(0, (float) $employee->advance_balance - (float) $entry->amount), 2);
                $employee->advance_payment = $employee->advance_balance;
                $employee->save();
            }

            // Mark entry as Reversed
            $entry->update([
                'status' => 2,
                'reversed_by' => auth()->id(),
                'reversed_at' => now(),
                'reverse_reason' => $reason,
            ]);

            // If reversing bonus_payment, also reverse its paired bonus award entry
            if ($entry->reference_type === 'bonus_payment' && $entry->reversed_entry_id) {
                EmployeeLedger::where('id', $entry->reversed_entry_id)
                    ->where('status', 1)
                    ->update([
                        'status' => 2,
                        'reversed_by' => auth()->id(),
                        'reversed_at' => now(),
                        'reverse_reason' => $reason,
                    ]);
            }

            // If reversing a bonus award that has a paired bonus_payment, reverse that payment & bank withdrawal too!
            if ($entry->reference_type === 'bonus') {
                $pairedPay = EmployeeLedger::where('reference_type', 'bonus_payment')
                    ->where('reversed_entry_id', $entry->id)
                    ->where('status', 1)
                    ->first();
                if ($pairedPay) {
                    if ($pairedPay->bank_id && $pairedPay->debit > 0) {
                        Transaction::create([
                            'transaction_type' => 'Bonus Payment Reversed',
                            'bank_id' => $pairedPay->bank_id,
                            'date' => date('Y-m-d'),
                            'branch_id' => $pairedPay->branch_id,
                            'employee_id' => $pairedPay->employee_id,
                            'debit' => null,
                            'credit' => $pairedPay->amount,
                            'created_by' => auth()->id(),
                        ]);
                        BankTransaction::create([
                            'trans_type' => 'deposit',
                            'pay_type' => 'emp_pay_reverse',
                            'date' => date('Y-m-d'),
                            'bank_id' => $pairedPay->bank_id,
                            'branch_id' => $pairedPay->branch_id,
                            'employee_id' => $pairedPay->employee_id,
                            'amount' => $pairedPay->amount,
                            'created_by' => auth()->id(),
                        ]);
                    }
                    $pairedPay->update([
                        'status' => 2,
                        'reversed_by' => auth()->id(),
                        'reversed_at' => now(),
                        'reverse_reason' => $reason,
                    ]);
                }
            }

            // Log Reversal Audit entry
            EmployeeLedger::create([
                'employee_id' => $employee->id,
                'branch_id' => $entry->branch_id,
                'reference_type' => 'reverse',
                'entry_type' => 'info',
                'amount' => $entry->amount,
                'credit' => 0,
                'debit' => 0,
                'reversed_entry_id' => $entry->id,
                'month' => $entry->month,
                'year' => $entry->year,
                'entry_date' => date('Y-m-d'),
                'status' => 1,
                'note' => "REVERSED {$entry->reference_label} (TK " . number_format($entry->amount, 2) . "). Reason: {$reason}",
                'created_by' => auth()->id(),
            ]);

            DB::commit();
            session()->flash('success', __('Entry reversed successfully! Bank & ledger balances updated.'));
        } catch (\Throwable $e) {
            DB::rollBack();
            session()->flash('error', __('Reverse failed: ') . $e->getMessage());
        }

        return back();
    }

    // Employee Salary Ledger Selector
    public function ledgerIndex()
    {
        $employees = Employee::with(['branch', 'department', 'designation'])->orderBy('name')->get();
        return view('backend.pages.payroll.ledger.index', compact('employees'));
    }

    // Dedicated Employee Salary Ledger & Full History
    public function employeeLedger(Request $request, $id)
    {
        $employee = Employee::with(['branch', 'department', 'designation'])->findOrFail($id);
        $employees = Employee::orderBy('name')->get(['id', 'name', 'phone']);
        $bank_accounts = BankAccount::where('status', 1)->orderBy('id', 'desc')->get();

        $allEntries = EmployeeLedger::with(['bank', 'creator', 'reverser', 'salarySheet'])
            ->where('employee_id', $employee->id)
            ->orderBy('entry_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // Compute running balance across ACTIVE entries only
        $runningBalance = 0.0;
        $totalSalary = 0.0;
        $totalBonus = 0.0;
        $totalAdvanceGiven = 0.0;
        $totalAdvanceAdjusted = 0.0;
        $totalDeduction = 0.0;
        $totalPaid = 0.0;

        foreach ($allEntries as $row) {
            if ((int) $row->status === 1) {
                $runningBalance += ((float) $row->credit - (float) $row->debit);

                if ($row->reference_type === 'salary_accrual') $totalSalary += (float) $row->credit;
                if ($row->reference_type === 'bonus') $totalBonus += (float) $row->credit;
                if ($row->reference_type === 'advance') $totalAdvanceGiven += (float) $row->debit;
                if ($row->reference_type === 'advance_adjustment') $totalAdvanceAdjusted += abs((float) $row->advance_effect);
                if ($row->reference_type === 'deduction') $totalDeduction += (float) $row->debit;
                if (in_array($row->reference_type, ['salary_payment', 'bonus_payment'], true)) $totalPaid += (float) $row->debit;
            }
            $row->running_balance = round($runningBalance, 2);
        }

        // Display newest first or oldest first (default chronological ascending like an accounting ledger)
        $entries = $request->get('sort') === 'desc' ? $allEntries->reverse()->values() : $allEntries;

        $salaryHistories = EmployeeSalaryHistory::with('user')
            ->where('employee_id', $employee->id)
            ->latest('effective_date')
            ->latest('id')
            ->get();

        $salarySheets = SalarySheet::with(['bank', 'reverser'])
            ->where('employee_id', $employee->id)
            ->latest('year')
            ->latest('month')
            ->get();

        $summary = [
            'current_salary' => round((float) $employee->salary, 2),
            'total_salary' => round($totalSalary, 2),
            'total_bonus' => round($totalBonus, 2),
            'total_advance_given' => round($totalAdvanceGiven, 2),
            'total_advance_adjusted' => round($totalAdvanceAdjusted, 2),
            'advance_balance' => round(max(0, (float) $employee->advance_balance), 2),
            'total_deduction' => round($totalDeduction, 2),
            'total_paid' => round($totalPaid, 2),
            'current_balance' => round($runningBalance, 2), // Positive = company owes employee, Negative = employee owes company
        ];

        return view('backend.pages.payroll.ledger.show', compact(
            'employee', 'employees', 'bank_accounts', 'entries', 'salaryHistories', 'salarySheets', 'summary'
        ));
    }
}
