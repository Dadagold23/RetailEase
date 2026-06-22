<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('retail_transactions', function (Blueprint $table) {
            if (!
            schema::hasColumn('retail_transactions','customer_id')){
                $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('retail_transactions', function (Blueprint $table) {
            if(Schema::hasColumn('retail_transactions','customer_id')){
                $table->dropConstrainedForeignId('customer_id');
            }
        });

    }
};
