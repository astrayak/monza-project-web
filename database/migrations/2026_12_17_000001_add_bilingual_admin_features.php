<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom bahasa Inggris untuk konten yang diisi admin.
        Schema::table('services', function (Blueprint $table) {
            $table->string('title_en')->nullable();
            $table->text('excerpt_en')->nullable();
            $table->text('description_en')->nullable();
            $table->json('features_en')->nullable();
            $table->string('price_label_en', 80)->nullable();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->string('title_en')->nullable();
            $table->string('category_en', 60)->nullable();
            $table->text('description_en')->nullable();
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('role_en', 150)->nullable();
            $table->text('quote_en')->nullable();
        });

        Schema::table('steps', function (Blueprint $table) {
            $table->string('title_en')->nullable();
            $table->text('description_en')->nullable();
        });

        Schema::table('stats', function (Blueprint $table) {
            $table->string('label_en', 80)->nullable();
        });

        // Log aktivitas admin: login, logout, dan sesi tidak aktif.
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id')->nullable()->index();
            $table->string('admin_name', 100)->nullable();
            $table->string('admin_email', 150)->nullable();
            $table->string('action', 20);
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });

        // Menu "Terhubung" di footer yang dikelola admin.
        Schema::create('footer_links', function (Blueprint $table) {
            $table->id();
            $table->string('label', 80);
            $table->string('label_en', 80)->nullable();
            $table->string('url', 255);
            $table->string('icon', 30)->default('globe');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_links');
        Schema::dropIfExists('activity_logs');

        Schema::table('stats', function (Blueprint $table) {
            $table->dropColumn(['label_en']);
        });
        Schema::table('steps', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'description_en']);
        });
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn(['role_en', 'quote_en']);
        });
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'category_en', 'description_en']);
        });
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'excerpt_en', 'description_en', 'features_en', 'price_label_en']);
        });
    }
};
