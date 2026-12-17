<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('print_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_whatsapp');
            $table->integer('quantity');
            $table->unsignedBigInteger('total_price');
            $table->unsignedBigInteger('dp_amount');
            $table->date('production_date');
            $table->text('design_notes')->nullable();
            $table->string('design_file')->nullable();
            $table->enum('dp_status', ['unpaid', 'verified', 'rejected'])->default('unpaid');
            $table->unsignedTinyInteger('production_stage')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
