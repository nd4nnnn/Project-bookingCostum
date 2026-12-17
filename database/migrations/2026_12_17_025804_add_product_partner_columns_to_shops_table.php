<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            if (!Schema::hasColumn('shops', 'product_partner_tier')) {
                $table->string('product_partner_tier')->nullable()->after('partner_expires_at');
            }
            if (!Schema::hasColumn('shops', 'product_partner_expires_at')) {
                $table->date('product_partner_expires_at')->nullable()->after('product_partner_tier');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn(['product_partner_tier', 'product_partner_expires_at']);
        });
    }
};