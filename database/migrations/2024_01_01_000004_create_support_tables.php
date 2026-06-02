<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // AI Moderation Logs
        Schema::create('ai_moderation_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('action', [
                'auto_published',
                'deleted_by_admin',
                'edited_by_admin',
                'hidden_by_admin',
                'restored',
                'fetch_error',
                'ai_rewrite_error',
            ]);
            $table->string('article_title')->nullable();
            $table->foreignUuid('article_id')->nullable()->constrained('articles')->nullOnDelete();
            $table->foreignUuid('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reason', 500)->nullable();
            $table->json('details')->nullable(); // extra context
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['action', 'created_at']);
            $table->index('admin_id');
        });

        // Scraper Logs
        Schema::create('scraper_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('source_type', ['news_api', 'web_scraper']);
            $table->string('source_name', 200)->nullable();
            $table->string('source_url')->nullable();
            $table->enum('status', ['success', 'failed', 'partial']);
            $table->unsignedInteger('articles_fetched')->default(0);
            $table->unsignedInteger('articles_published')->default(0);
            $table->unsignedInteger('articles_skipped')->default(0);
            $table->text('error_message')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->timestamp('ran_at')->useCurrent();

            $table->index(['source_type', 'ran_at']);
            $table->index(['status', 'ran_at']);
        });

        // Audit Logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100); // e.g. 'article.created', 'user.deleted'
            $table->string('model_type', 100)->nullable();
            $table->string('model_id', 50)->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'created_at']);
            $table->index(['model_type', 'model_id']);
            $table->index('action');
        });

        // Push Notification Subscriptions
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('endpoint')->unique();
            $table->string('p256dh_key')->nullable();
            $table->string('auth_key')->nullable();
            $table->string('user_agent')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('scraper_logs');
        Schema::dropIfExists('ai_moderation_logs');
    }
};
