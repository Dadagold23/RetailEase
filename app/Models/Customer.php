<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{  
        use BelongsToTenant;

        protected $fillable = [
            'tenant_id',
            'store_id',
            'customer_code',
            'name',
            'email',
            'phone',
            'address',
            'date_of_birth',
            'loyalty_points',
            'status',
        ];

        protected $casts = [
            'date_of_birth' => 'date',
        ];

        public function tenant(): BelongsTo
        {
            return $this->belongsTo(Tenant::class);
        }

        public function store(): BelongsTo
        {
            return $this->belongsTo(Store::class);
        }
        public function retailTransactions()
        {
            return $this->hasMany(\App\Models\RetailTransaction::class, 'customer_id');
        }
        public function loyaltyTransactions()
        {
            return $this->hasMany(\App\Models\LoyaltyTransaction::class);
        }
}
