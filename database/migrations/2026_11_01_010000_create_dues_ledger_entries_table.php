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
        Schema::create('dues_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dues_account_id')->constrained('dues_accounts')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('official_receipt_id')->nullable()->constrained('official_receipts')->nullOnDelete();
            $table->string('transaction_type')->index();
            $table->string('entry_type')->index();
            $table->string('period')->nullable()->index();
            $table->date('due_date')->nullable();
            $table->string('reference_number')->nullable()->index();
            $table->decimal('amount', 10, 2);
            $table->decimal('running_balance', 10, 2);
            $table->string('description');
            $table->string('status')->default('posted')->index();
            $table->text('void_reason')->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->foreignId('voided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['dues_account_id', 'created_at'], 'dues_ledger_entries_account_date_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dues_ledger_entries');
    }
};
