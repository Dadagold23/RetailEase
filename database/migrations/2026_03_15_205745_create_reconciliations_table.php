<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('cashier_shift_id')->nullable()->constrained('cashier_shifts')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('business_date');
            $table->decimal('expected_sales', 12, 2)->default(0);
            $table->decimal('actual_sales', 12, 2)->default(0);
            $table->decimal('expected_cash', 12, 2)->default(0);
            $table->decimal('actual_cash', 12, 2)->default(0);
            $table->decimal('cash_variance', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->string('status')->default('closed');
            $table->timestamps();

            $table->index(['tenant_id', 'business_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reconciliations');
    }
};
