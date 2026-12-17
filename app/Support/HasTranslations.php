<?php

namespace App\Support;

/**
 * Ambil nilai kolom sesuai bahasa aktif. Kolom bahasa Inggris memakai akhiran _en.
 */
trait HasTranslations
{
    public function tr(string $field): mixed
    {
        if (app()->getLocale() === 'en') {
            $english = $this->getAttribute($field.'_en');

            if (is_array($english) ? count($english) > 0 : filled($english)) {
                return $english;
            }
        }

        return $this->getAttribute($field);
    }
}
