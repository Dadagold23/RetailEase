<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('brand_name')->nullable()->after('name');
            $table->string('logo')->nullable()->after('brand_name');
            $table->string('favicon')->nullable()->after('logo');
            $table->string('meta_title')->nullable()->after('favicon');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->string('meta_image')->nullable()->after('meta_description');
            $table->string('primary_color', 20)->nullable()->after('meta_image');
            $table->string('secondary_color', 20)->nullable()->after('primary_color');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'brand_name',
                'logo',
                'favicon',
                'meta_title',
                'meta_description',
                'meta_image',
                'primary_color',
                'secondary_color',
            ]);
        });
    }
};
