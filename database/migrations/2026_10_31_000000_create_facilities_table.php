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
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('court')->index();
            $table->string('location')->default('Phase 1 Main Compound');
            $table->text('description');
            $table->unsignedSmallInteger('capacity_seated')->default(50);
            $table->unsignedSmallInteger('capacity_standing')->default(100);
            $table->text('amenities')->nullable();
            $table->text('rules')->nullable();
            $table->decimal('member_rate', 10, 2)->default(0);
            $table->decimal('non_member_rate', 10, 2)->default(0);
            $table->string('rate_unit')->default('per_4_hours');
            $table->decimal('lighting_fee', 10, 2)->default(0);
            $table->decimal('security_deposit', 10, 2)->default(0);
            $table->boolean('is_open_for_reservation')->default(true)->index();
            $table->string('status')->default('open')->index();
            $table->string('opening_time', 5)->default('06:00');
            $table->string('closing_time', 5)->default('22:00');
            $table->unsignedTinyInteger('min_booking_hours')->default(2);
            $table->unsignedTinyInteger('max_booking_hours')->default(8);
            $table->unsignedTinyInteger('advance_lead_days')->default(3);
            $table->date('available_from_date')->nullable()->index();
            $table->date('available_until_date')->nullable()->index();
            $table->json('available_days')->nullable();
            $table->text('unavailable_dates')->nullable();
            $table->text('availability_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'is_open_for_reservation']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
