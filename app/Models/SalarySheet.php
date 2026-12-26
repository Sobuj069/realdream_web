<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalarySheet extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'branch_id', 'month', 'year', 
        'absent_days', 'late_days', 'present_days', 'leave_days',
        'overtime_hours', 'overtime_rate', 'overtime_amount',
        'present_amount', 'gross_salary', 'bonus', 'deduction',
        'advance_deduction', 'net_pay', 'paid_amount',
        'status', 'payment_date', 'bank_id', 'note',
        'transaction_id', 'bank_transaction_id',
        'reversed_at', 'reversed_by', 'reverse_reason',
        'created_by'
    ];

    protected $casts = [
        'reversed_at' => 'datetime',
        'gross_salary' => 'float',
        'overtime_hours' => 'float',
        'overtime_rate' => 'float',
        'overtime_amount' => 'float',
        'bonus' => 'float',
        'deduction' => 'float',
        'advance_deduction' => 'float',
        'net_pay' => 'float',
        'paid_amount' => 'float',
    ];

    public function reverser()
    {
        return $this->belongsTo(User::class, 'reversed_by');
    }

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
}
