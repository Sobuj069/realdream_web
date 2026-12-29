<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function websiteOrders()
    {
        return $this->hasMany(WebsiteOrder::class, 'customer_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function discountGroup()
    {
        return $this->belongsTo(DiscountGroup::class, 'discount_group_id');
    }

    public static function isWalkIn($customer): bool
    {
        if (!$customer) {
            return false;
        }
        $name = strtolower(trim((string) $customer->name));
        return in_array($name, ['walk-in customer', 'walk-in-customer', 'walking customer'], true);
    }

    public static function ensureWalkInForBranch(?int $branchId): ?self
    {
        if (!$branchId) {
            return null;
        }
        $existing = static::where('branch_id', $branchId)
            ->where(function ($q) {
                $q->whereRaw('LOWER(TRIM(name)) IN (?, ?, ?)', ['walk-in customer', 'walk-in-customer', 'walking customer'])
                  ->orWhere('phone', '01700000000');
            })
            ->first();

        if ($existing) {
            return $existing;
        }

        return static::create([
            'date' => date('Y-m-d'),
            'branch_id' => $branchId,
            'name' => 'Walk-in Customer',
            'phone' => '01700000000',
            'address' => 'Walk-in',
            'status' => 1,
        ]);
    }
}
