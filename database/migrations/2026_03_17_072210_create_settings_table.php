<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
            $table->string('group_name')->default('general');
            $table->string('key_name');
            $table->longText('value')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'group_name', 'key_name'], 'settings_unique_scope');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
