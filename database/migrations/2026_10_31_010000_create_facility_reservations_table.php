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
        Schema::create('facility_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->foreignId('facility_id')->constrained('facilities')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('booker_type')->default('resident')->index();
            $table->string('booked_by_name');
            $table->string('booked_by_phone');
            $table->string('house_no')->nullable();
            $table->string('street_name')->nullable();
            $table->string('event_title');
            $table->string('purpose')->default('sports')->index();
            $table->date('reservation_date')->index();
            $table->string('start_time', 5);
            $table->string('end_time', 5);
            $table->decimal('duration_hours', 5, 2)->default(1);
            $table->unsignedSmallInteger('attendees_count')->default(10);
            $table->boolean('with_lighting')->default(false);
            $table->decimal('base_fee', 10, 2)->default(0);
            $table->decimal('lighting_fee', 10, 2)->default(0);
            $table->decimal('security_deposit', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->string('payment_status')->default('unpaid')->index();
            $table->string('or_number')->nullable();
            $table->string('status')->default('pending')->index();
            $table->text('notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(
                ['facility_id', 'reservation_date', 'status', 'start_time', 'end_time'],
                'facility_reservations_schedule_idx'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facility_reservations');
    }
};
