<?php

namespace App\Models;

use App\Support\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasTranslations;

    protected $fillable = [
        'features_en',
        'description_en',
        'excerpt_en',
        'title_en',
        'price_label_en',
        'title',
        'icon',
        'excerpt',
        'description',
        'features',
        'price_label',
        'price_original',
        'price_discount',
        'discount_label',
        'discount_label_en',
        'discount_percent',
        'promo_text',
        'promo_text_en',
        'image',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'features_en' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'discount_percent' => 'float',
        ];
    }

    /**
     * Ubah teks harga seperti "Rp1.200.000", "1,2jt", atau "1.2 juta" menjadi angka.
     */
    public static function parseMoney(?string $text): ?float
    {
        $raw = strtolower(trim((string) $text));

        if ($raw === '') {
            return null;
        }

        $raw = str_replace(["\xc2\xa0", ' '], '', $raw);
        $raw = preg_replace('/^rp\.?/i', '', $raw) ?? $raw;

        $multiplier = 1.0;
        if (preg_match('/(jt|juta)$/', $raw)) {
            $multiplier = 1000000.0;
            $raw = preg_replace('/(jt|juta)$/', '', $raw) ?? $raw;
        } elseif (preg_match('/(rb|ribu|k)$/', $raw)) {
            $multiplier = 1000.0;
            $raw = preg_replace('/(rb|ribu|k)$/', '', $raw) ?? $raw;
        } elseif (preg_match('/(m|miliar)$/', $raw)) {
            $multiplier = 1000000000.0;
            $raw = preg_replace('/(m|miliar)$/', '', $raw) ?? $raw;
        }

        if ($multiplier > 1.0) {
            $raw = str_replace(',', '.', $raw);
            $raw = preg_replace('/[^0-9.]/', '', $raw) ?? '';
            if (substr_count($raw, '.') > 1) {
                return null;
            }
            if ($raw === '' || ! is_numeric($raw)) {
                return null;
            }

            return ((float) $raw) * $multiplier;
        }

        $raw = preg_replace('/[^0-9.,]/', '', $raw) ?? '';
        if ($raw === '') {
            return null;
        }

        if (str_contains($raw, ',')) {
            // "1,2" = desimal, "1,200,000" = pemisah ribuan.
            $raw = preg_match('/,\d{1,2}$/', $raw) && ! str_contains($raw, '.')
                ? str_replace(',', '.', $raw)
                : str_replace(',', '', $raw);
        }

        $raw = str_replace('.', '', $raw);

        return is_numeric($raw) ? (float) $raw : null;
    }

    public static function formatRupiah(float $value): string
    {
        return 'Rp'.number_format((float) round($value), 0, ',', '.');
    }

    /**
     * Rapikan teks harga agar selalu memakai awalan Rp bila berisi angka.
     */
    public static function formatPriceText(?string $text): string
    {
        $text = trim((string) $text);

        if ($text === '') {
            return '';
        }

        if (preg_match('/rp/i', $text)) {
            $amount = self::parseMoney($text);

            return $amount !== null ? self::formatRupiah($amount) : $text;
        }

        $amount = self::parseMoney($text);

        if ($amount !== null) {
            return self::formatRupiah($amount);
        }

        // Teks seperti "Mulai dari 2,5jt" tetap diberi Rp setelah kata pertama yang berisi angka.
        return preg_replace('/(?<![\w])(\d[\d.,]*\s?(?:jt|juta|rb|ribu|k|m)?)/i', 'Rp$1', $text, 1) ?? $text;
    }

    /**
     * Label diskon untuk ditampilkan; otomatis "Hemat X%" bila persen diisi.
     */
    public function discountText(): string
    {
        $label = trim((string) $this->tr('discount_label'));

        if ($label !== '') {
            return $label;
        }

        $percent = (float) ($this->discount_percent ?? 0);

        if ($percent > 0) {
            $formatted = rtrim(rtrim(number_format($percent, 2, ',', ''), '0'), ',');

            return app()->getLocale() === 'en' ? 'Save '.$formatted.'%' : 'Hemat '.$formatted.'%';
        }

        return '';
    }

    public function media()
    {
        return $this->hasMany(ServiceMedia::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
