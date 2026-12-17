<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            // Tripwire Rp99.000: none | requested | active
            $table->string('fast_track_status')->default('none')->after('status');
            // Profit Maximizer: regular | featured_300 | top_750
            $table->string('partner_tier')->default('regular')->after('fast_track_status');
            $table->date('partner_expires_at')->nullable()->after('partner_tier');
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn(['fast_track_status', 'partner_tier', 'partner_expires_at']);
        });
    }
};