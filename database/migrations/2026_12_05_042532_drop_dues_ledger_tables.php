<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('dues_ledger_entries');
        Schema::dropIfExists('dues_accounts');

        if (Schema::hasTable('permissions')) {
            DB::table('permissions')->where('name', 'finance.ledger')->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tables and module were permanently removed.
    }
};
