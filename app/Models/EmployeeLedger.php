<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLedger extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'amount' => 'float',
        'credit' => 'float',
        'debit' => 'float',
        'advance_effect' => 'float',
        'entry_date' => 'date',
        'reversed_at' => 'datetime',
        'status' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function bank()
    {
        return $this->belongsTo(BankAccount::class, 'bank_id');
    }

    public function salarySheet()
    {
        return $this->belongsTo(SalarySheet::class, 'salary_sheet_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reverser()
    {
        return $this->belongsTo(User::class, 'reversed_by');
    }

    public function getReferenceLabelAttribute(): string
    {
        return match ($this->reference_type) {
            'advance' => 'Advance Given',
            'advance_adjustment' => 'Advance Adjusted',
            'bonus' => 'Bonus Awarded',
            'bonus_payment' => 'Bonus Paid',
            'deduction' => 'Deduction',
            'salary_accrual' => 'Monthly Salary',
            'salary_payment' => 'Salary Paid',
            'salary_update' => 'Salary Updated',
            'reverse' => 'Reversal',
            default => ucwords(str_replace('_', ' ', (string) $this->reference_type)),
        };
    }

    public function canReverse(): bool
    {
        return $this->status === 1
            && $this->salary_sheet_id === null
            && in_array($this->reference_type, ['advance', 'bonus', 'bonus_payment', 'deduction'], true);
    }
}
