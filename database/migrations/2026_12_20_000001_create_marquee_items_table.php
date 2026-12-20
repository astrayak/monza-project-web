<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marquee_items', function (Blueprint $table) {
            $table->id();
            $table->string('text', 120);
            $table->string('text_en', 120)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Pindahkan teks berjalan lama dari pengaturan ke tabel baru agar bisa di-CRUD.
        if (! Schema::hasTable('settings')) {
            return;
        }

        $id = (string) (DB::table('settings')->where('key', 'hero_marquee')->value('value') ?? '');
        $en = (string) (DB::table('settings')->where('key', 'hero_marquee_en')->value('value') ?? '');

        if (trim($id) === '') {
            $id = 'Creative Strategy, Brand Identity, Web Experience, Mobile App, AI Content, Interactive Event, Motion & 3D, Digital Growth';
            $en = 'Creative Strategy, Brand Identity, Web Experience, Mobile App, AI Content, Interactive Event, Motion & 3D, Digital Growth';
        }

        $split = static fn (string $text): array => collect(preg_split('/[,\r\n]+/', $text))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $items = $split($id);
        $itemsEn = $split($en);

        if ($items === [] || DB::table('marquee_items')->exists()) {
            return;
        }

        foreach ($items as $index => $text) {
            DB::table('marquee_items')->insert([
                'text' => mb_substr($text, 0, 120),
                'text_en' => isset($itemsEn[$index]) ? mb_substr($itemsEn[$index], 0, 120) : null,
                'is_active' => true,
                'sort_order' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('marquee_items');
    }
};
