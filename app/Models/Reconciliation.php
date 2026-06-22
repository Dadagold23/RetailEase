<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reconciliation extends Model
{
    public function scopeForCurrentTenant($query)
    {
        if (! auth()->check()) {
            return $query;
        }

        return $query->where('tenant_id', auth()->user()->tenant_id);
    }

    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'store_id',
        'cashier_shift_id',
        'user_id',
        'business_date',
        'expected_sales',
        'actual_sales',
        'expected_cash',
        'actual_cash',
        'cash_variance',
        'notes',
        'status',
    ];

    protected $casts = [
        'business_date' => 'date',
        'expected_sales' => 'decimal:2',
        'actual_sales' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'actual_cash' => 'decimal:2',
        'cash_variance' => 'decimal:2',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function cashierShift(): BelongsTo
    {
        return $this->belongsTo(CashierShift::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
