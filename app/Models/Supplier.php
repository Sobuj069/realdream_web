<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $guarded = [];  

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public static function isWalkIn($supplier): bool
    {
        if (!$supplier) {
            return false;
        }
        $name = strtolower(trim((string) $supplier->name));
        return in_array($name, ['walk-in supplier', 'walk-in-supplier', 'walking supplier'], true) || (int) $supplier->id === 1;
    }

    public static function ensureWalkInForBranch(?int $branchId): ?self
    {
        if (!$branchId) {
            return null;
        }
        $existing = static::where('branch_id', $branchId)
            ->where(function ($q) {
                $q->whereRaw('LOWER(TRIM(name)) IN (?, ?, ?)', ['walk-in supplier', 'walk-in-supplier', 'walking supplier'])
                  ->orWhere('phone', '01700000000');
            })
            ->first();

        if ($existing) {
            return $existing;
        }

        return static::create([
            'date' => date('Y-m-d'),
            'branch_id' => $branchId,
            'name' => 'Walk-in Supplier',
            'phone' => '01700000000',
            'address' => 'Walk-in',
            'advance_amount' => 0,
            'due_amount' => 0,
            'status' => 1,
        ]);
    }
}
