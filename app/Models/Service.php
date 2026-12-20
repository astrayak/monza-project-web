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
        'price_original',
        'price_discount',
        'discount_label',
        'discount_label_en',
        'promo_text',
        'promo_text_en',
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
        ];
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
