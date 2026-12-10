<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('community_inquiry_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_inquiry_id')->constrained('community_inquiries')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sender_type', 20)->index(); // 'admin' or 'resident'
            $table->string('sender_name');
            $table->text('message');
            $table->timestamps();

            $table->index(['community_inquiry_id', 'created_at'], 'inquiry_replies_thread_idx');
        });

        // Backfill existing admin replies into the thread table
        $existingReplied = DB::table('community_inquiries')
            ->leftJoin('users', 'community_inquiries.replied_by', '=', 'users.id')
            ->whereNotNull('community_inquiries.admin_reply')
            ->where('community_inquiries.admin_reply', '!=', '')
            ->select([
                'community_inquiries.id as inquiry_id',
                'community_inquiries.replied_by',
                'community_inquiries.admin_reply',
                'community_inquiries.replied_at',
                'community_inquiries.updated_at',
                'users.name as responder_name',
            ])
            ->get();

        $rows = [];
        foreach ($existingReplied as $item) {
            $timestamp = $item->replied_at ?? $item->updated_at ?? now();
            $rows[] = [
                'community_inquiry_id' => $item->inquiry_id,
                'user_id' => $item->replied_by,
                'sender_type' => 'admin',
                'sender_name' => $item->responder_name ?: 'BN1 HOA Administration',
                'message' => $item->admin_reply,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        if ($rows !== []) {
            DB::table('community_inquiry_replies')->insert($rows);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('community_inquiry_replies');
    }
};
