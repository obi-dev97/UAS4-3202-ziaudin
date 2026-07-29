<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->after('category_id')->constrained('tenants')->nullOnDelete();
            $table->integer('early_bird_price')->nullable()->after('price');
            $table->integer('presale_price')->nullable()->after('early_bird_price');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tenant_id');
            $table->dropColumn(['early_bird_price', 'presale_price']);
        });
    }
};
