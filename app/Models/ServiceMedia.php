<?php

namespace App\Models;

use App\Support\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ServiceMedia extends Model
{
    use HasTranslations;

    protected $table = 'service_media';

    protected $fillable = [
        'service_id',
        'type',
        'path',
        'url',
        'caption',
        'caption_en',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function src(): string
    {
        if (filled($this->url)) {
            return (string) $this->url;
        }

        return media_url($this->path);
    }

    /**
     * Data ringkas untuk modal demo di situs publik.
     *
     * @return array{type: string, src: string, caption: string}
     */
    public function toDemoArray(): array
    {
        $type = in_array($this->type, ['video', 'audio'], true) ? $this->type : 'image';

        return [
            'type' => $type,
            'src' => $this->src(),
            'caption' => (string) $this->tr('caption'),
        ];
    }
}
