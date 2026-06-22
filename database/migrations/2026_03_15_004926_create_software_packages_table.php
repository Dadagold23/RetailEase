<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('software_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
            $table->string('name');
            $table->string('platform');
            $table->string('version');
            $table->string('file_path')->nullable();
            $table->string('checksum')->nullable();
            $table->text('release_notes')->nullable();
            $table->enum('status', ['draft', 'released', 'archived'])->default('draft');
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('software_packages');
    }
};
