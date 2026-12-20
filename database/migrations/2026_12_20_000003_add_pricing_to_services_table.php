<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('price_original', 80)->nullable()->after('price_label');
            $table->string('price_discount', 80)->nullable()->after('price_original');
            $table->string('discount_label', 60)->nullable()->after('price_discount');
            $table->string('discount_label_en', 60)->nullable()->after('discount_label');
            $table->string('promo_text', 160)->nullable()->after('discount_label_en');
            $table->string('promo_text_en', 160)->nullable()->after('promo_text');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'price_original',
                'price_discount',
                'discount_label',
                'discount_label_en',
                'promo_text',
                'promo_text_en',
            ]);
        });
    }
};
