<?php

namespace App\Http\Controllers\Backend;

use App\Models\Branch;
use App\Models\Employee;
use App\Models\BankAccount;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\BankTransaction;
use App\Models\EmployeePayments;
use App\Models\EmployeeLedger;
use App\Models\EmployeeSalaryHistory;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        $query = Employee::orderBy('id', 'DESC');

        if($userBranchId == 1){
            if($filterBranchId){
                $query->where('branch_id', $filterBranchId);
            }
        }else{
            $query->where('branch_id', $userBranchId);
        }

        if ($request->name != null) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->phone != null) {
            $query->where('phone', 'like', '%' . $request->phone . '%');
        }

        $employees = $query->paginate(20)->appends($request->all());
        $bankAccounts = BankAccount::orderBy('id', 'DESC')->get();
        $allBranch = Branch::orderBy('id', 'asc')->get();
        
        $name = $request->name;
        $phone = $request->phone;

        return view('backend.pages.employee.index', compact('employees', 'bankAccounts', 'allBranch', 'name', 'phone'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
        ]);

        $employee = new Employee();
        $employee->date = date('Y-m-d');
        if (auth()->user()->branch_id == 1) {
            $employee->branch_id = $request->branch_id;
        } else {
            $employee->branch_id = auth()->user()->branch_id;
        }
        $employee->name = $request->name;
        $employee->father_name = $request->father_name;
        $employee->mother_name = $request->mother_name;
        $employee->phone = $request->phone;
        $employee->email = $request->email;
        $employee->nid = $request->nid;
        $employee->dob = $request->dob;
        $employee->address = $request->address;
        $employee->joining_date = $request->joining_date;
        $employee->department_id = $request->department_id;
        $employee->designation_id = $request->designation_id;
        $employee->gender = $request->gender;
        $employee->salary = $request->salary;
        $employee->advance_balance = 0;
        $employee->commission = $request->commission;
        $employee->created_by = auth()->user()->id;
        $employee->save();

        if ((float) ($request->salary ?? 0) > 0) {
            EmployeeSalaryHistory::create([
                'employee_id' => $employee->id,
                'branch_id' => $employee->branch_id,
                'old_salary' => 0,
                'new_salary' => (float) $request->salary,
                'effective_date' => $request->joining_date ?: date('Y-m-d'),
                'reason' => 'Initial salary on onboarding',
                'changed_by' => auth()->id(),
            ]);
        }

        session()->flash('success', __('Employee Create successfully'));
        return back();
    }

    public function salaryDetails($id)
    {
        $employee = Employee::where('id',$id)->first();
        $employee_payment = EmployeePayments::where('employee_id', $employee->id)->orderBy('id', 'DESC')->get();
        return view('backend.pages.employee.details', compact('employee', 'employee_payment'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function PaymentStore(Request $request, $id)
    {
        $request->validate([
            'payment_amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_type' => 'required|in:Salary,Advance,Bonus',
            'payment_method' => 'required|exists:bank_accounts,id',
        ]);

        DB::transaction(function () use ($request, $id) {
            $employee = Employee::lockForUpdate()->findOrFail($id);
            $amount = round((float) $request->payment_amount, 2);
            $paymentDate = $request->payment_date;
            $dt = Carbon::parse($paymentDate);
            $type = $request->payment_type;
            $note = trim((string) ($request->note ?? "{$type} payment"));

            $tx = Transaction::create([
                'transaction_type' => "Employee {$type} Payment",
                'bank_id' => $request->payment_method,
                'date' => $paymentDate,
                'branch_id' => $employee->branch_id,
                'employee_id' => $employee->id,
                'debit' => $amount,
                'credit' => null,
                'created_by' => auth()->id(),
            ]);

            $btx = BankTransaction::create([
                'trans_type' => 'withdraw',
                'pay_type' => 'emp_pay',
                'date' => $paymentDate,
                'branch_id' => $employee->branch_id,
                'bank_id' => $request->payment_method,
                'employee_id' => $employee->id,
                'amount' => $amount,
                'created_by' => auth()->id(),
            ]);

            if ($type === 'Advance') {
                $employee->advance_balance = round(max(0, (float) $employee->advance_balance) + $amount, 2);
                $employee->advance_payment = $employee->advance_balance;
                EmployeeLedger::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $employee->branch_id,
                    'reference_type' => 'advance',
                    'entry_type' => 'debit',
                    'amount' => $amount,
                    'credit' => 0,
                    'debit' => $amount,
                    'advance_effect' => $amount,
                    'bank_id' => $request->payment_method,
                    'transaction_id' => $tx->id,
                    'bank_transaction_id' => $btx->id,
                    'month' => $dt->month,
                    'year' => $dt->year,
                    'entry_date' => $paymentDate,
                    'status' => 1,
                    'note' => $note,
                    'created_by' => auth()->id(),
                ]);
            } elseif ($type === 'Bonus') {
                $award = EmployeeLedger::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $employee->branch_id,
                    'reference_type' => 'bonus',
                    'entry_type' => 'credit',
                    'amount' => $amount,
                    'credit' => $amount,
                    'debit' => 0,
                    'month' => $dt->month,
                    'year' => $dt->year,
                    'entry_date' => $paymentDate,
                    'status' => 1,
                    'note' => $note,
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
                    'bank_id' => $request->payment_method,
                    'transaction_id' => $tx->id,
                    'bank_transaction_id' => $btx->id,
                    'reversed_entry_id' => $award->id,
                    'month' => $dt->month,
                    'year' => $dt->year,
                    'entry_date' => $paymentDate,
                    'status' => 1,
                    'note' => "Bonus paid: {$note}",
                    'created_by' => auth()->id(),
                ]);
            } else {
                // Direct Salary payment
                EmployeeLedger::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $employee->branch_id,
                    'reference_type' => 'salary_accrual',
                    'entry_type' => 'credit',
                    'amount' => $amount,
                    'credit' => $amount,
                    'debit' => 0,
                    'month' => $dt->month,
                    'year' => $dt->year,
                    'entry_date' => $paymentDate,
                    'status' => 1,
                    'note' => "Direct salary for " . $dt->format('F Y'),
                    'created_by' => auth()->id(),
                ]);
                EmployeeLedger::create([
                    'employee_id' => $employee->id,
                    'branch_id' => $employee->branch_id,
                    'reference_type' => 'salary_payment',
                    'entry_type' => 'debit',
                    'amount' => $amount,
                    'credit' => 0,
                    'debit' => $amount,
                    'bank_id' => $request->payment_method,
                    'transaction_id' => $tx->id,
                    'bank_transaction_id' => $btx->id,
                    'month' => $dt->month,
                    'year' => $dt->year,
                    'entry_date' => $paymentDate,
                    'status' => 1,
                    'note' => $note,
                    'created_by' => auth()->id(),
                ]);
            }

            $employee->payment_date = $paymentDate;
            $employee->save();

            EmployeePayments::create([
                'employee_id' => $employee->id,
                'date' => date('Y-m-d'),
                'branch_id' => $employee->branch_id,
                'month' => $dt->copy()->startOfMonth()->toDateString(),
                'payment_type' => $type,
                'payment' => $amount,
                'bank_id' => $request->payment_method,
                'payment_date' => $paymentDate,
                'created_by' => auth()->id(),
                'note' => $note,
            ]);
        });

        session()->flash('success', __('Employee payment saved & ledger updated!'));
        return back();
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);
        $oldSalary = round((float) $employee->salary, 2);
        $newSalary = round((float) ($request->salary ?? $oldSalary), 2);

        $employee->update([
            'name' => $request->name,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'nid' => $request->nid,
            'dob' => $request->dob,
            'address' => $request->address,
            'gender' => $request->gender,
            'department_id' => $request->department_id,
            'designation_id' => $request->designation_id,
            'branch_id' => (auth()->user()->branch_id == 1 && $request->filled('branch_id')) ? $request->branch_id : $employee->branch_id,
            'salary' => $newSalary,
            'commission' => $request->commission,
        ]);

        if (abs($newSalary - $oldSalary) >= 0.01) {
            EmployeeSalaryHistory::create([
                'employee_id' => $employee->id,
                'branch_id' => $employee->branch_id,
                'old_salary' => $oldSalary,
                'new_salary' => $newSalary,
                'effective_date' => date('Y-m-d'),
                'reason' => 'Updated from Employee Edit form',
                'changed_by' => auth()->id(),
            ]);

            EmployeeLedger::create([
                'employee_id' => $employee->id,
                'branch_id' => $employee->branch_id,
                'reference_type' => 'salary_update',
                'entry_type' => 'info',
                'amount' => $newSalary,
                'credit' => 0,
                'debit' => 0,
                'month' => (int) date('n'),
                'year' => (int) date('Y'),
                'entry_date' => date('Y-m-d'),
                'status' => 1,
                'note' => "Salary updated: TK " . number_format($oldSalary, 2) . " → TK " . number_format($newSalary, 2) . " (Employee Edit)",
                'created_by' => auth()->id(),
            ]);
        }

        session()->flash('success', __('Employee updated successfully'));
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employe = Employee::find($id);
        $employe->delete();
        session()->flash('success', __('Employee deleted successfully'));
        return back();
    }
}
