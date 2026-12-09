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
        Schema::create('official_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('or_number')->unique();
            $table->string('payor_name');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('house_no')->nullable();
            $table->string('street_name')->nullable();
            $table->string('category')->default('monthly_dues')->index();
            $table->foreignId('facility_reservation_id')->nullable()->constrained('facility_reservations')->nullOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('payment_method')->default('cash')->index();
            $table->string('reference_number')->nullable();
            $table->string('check_bank_name')->nullable();
            $table->date('payment_date')->index();
            $table->string('status')->default('issued')->index();
            $table->text('void_reason')->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->foreignId('voided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('issued_by')->constrained('users')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['payment_date', 'status', 'category'], 'official_receipts_reporting_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('official_receipts');
    }
};
