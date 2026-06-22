<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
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
        'user_id',
        'category',
        'title',
        'description',
        'amount',
        'expense_date',
        'payment_method',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
