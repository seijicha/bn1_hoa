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
        Schema::create('advisories', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('general')->index();
            $table->text('summary');
            $table->longText('content');
            $table->string('affected_areas')->default('General Community');
            $table->string('issuing_office')->default('HOA Administration Office');
            $table->string('schedule_details')->nullable();
            $table->boolean('is_pinned')->default(false)->index();
            $table->boolean('is_urgent')->default(false)->index();
            $table->string('status')->default('published')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamp('expires_at')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['is_pinned', 'published_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advisories');
    }
};
