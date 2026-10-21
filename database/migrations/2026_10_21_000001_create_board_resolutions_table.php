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
        Schema::create('board_resolutions', function (Blueprint $table) {
            $table->id();
            $table->string('resolution_number')->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('series_year')->index();
            $table->string('category')->default('policy')->index();
            $table->text('summary');
            $table->longText('content');
            $table->string('status')->default('approved')->index();
            $table->string('meeting_type')->default('regular_board')->index();
            $table->string('voting_result')->nullable();
            $table->text('signatories')->nullable();
            $table->date('adopted_at')->nullable()->index();
            $table->date('effective_date')->nullable();
            $table->string('attachment_path')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'adopted_at']);
            $table->index(['series_year', 'status']);
            $table->index(['category', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('board_resolutions');
    }
};
