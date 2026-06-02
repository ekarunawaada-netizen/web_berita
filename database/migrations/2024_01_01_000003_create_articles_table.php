<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('image_url')->nullable();
            $table->string('image_caption', 500)->nullable();

            // Source info (for scraped/API articles)
            $table->string('source_url')->nullable();
            $table->string('source_name', 200)->nullable();

            // AI metadata
            $table->boolean('is_ai')->default(false);
            $table->string('ai_model', 50)->nullable(); // e.g. 'gpt-4o', 'gemini-1.5-flash'
            $table->integer('ai_tokens_used')->nullable();
            $table->json('ai_metadata')->nullable(); // raw prompt/response metadata

            // SEO fields
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->json('og_data')->nullable();

            // Relations
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('author_id')->nullable()->constrained('users')->nullOnDelete();

            // Engagement
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedInteger('read_time_minutes')->default(1);
            $table->unsignedInteger('shares_count')->default(0);

            // Workflow
            $table->enum('status', ['draft', 'pending_review', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_breaking')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('allow_comments')->default(true);

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'status']);
            $table->index(['is_ai', 'status']);
            $table->index('is_breaking');
            $table->index('is_featured');
            $table->index('views_count');

            // Full-text search (PostgreSQL)
            // Note: For PostgreSQL full-text, we handle this via a DB::statement in seeder
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
