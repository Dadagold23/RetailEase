<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'store_id',
        'retail_transaction_id',
        'cashier_id',
        'refund_ref',
        'refund_amount',
        'reason',
        'status',
        'refunded_at',
        'refund_type',
        'items_json',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'refunded_at' => 'datetime',
        'items_json' => 'array',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(RetailTransaction::class, 'retail_transaction_id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}
