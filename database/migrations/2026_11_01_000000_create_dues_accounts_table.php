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
        Schema::create('dues_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('account_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('house_no');
            $table->string('street_name');
            $table->decimal('monthly_due_amount', 10, 2)->default(500.00);
            $table->decimal('current_balance', 10, 2)->default(0.00);
            $table->string('status')->default('good_standing')->index();
            $table->date('last_assessed_at')->nullable();
            $table->date('last_payment_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'current_balance'], 'dues_accounts_status_balance_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dues_accounts');
    }
};
