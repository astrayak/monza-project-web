<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Penghitung kunjungan harian situs publik.
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();
        });

        // Contoh karya (foto/video) untuk setiap layanan yang tampil saat kartu diklik.
        Schema::create('service_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('type', 10)->default('image');
            $table->string('path')->nullable();
            $table->string('url', 500)->nullable();
            $table->string('caption', 160)->nullable();
            $table->string('caption_en', 160)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_media');
        Schema::dropIfExists('visits');
    }
};
