<?php

use Illuminate\Support\Str;

if (! function_exists('rich_text')) {
    /**
     * Ubah teks dengan penanda format (**tebal**, *miring*, __garis bawah__,
     * ~~coret~~) menjadi HTML aman. Semua tag lain di-escape lebih dulu.
     */
    function rich_text(?string $text): string
    {
        $safe = e((string) $text);
        $safe = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $safe) ?? $safe;
        $safe = preg_replace('/__(.+?)__/s', '<u>$1</u>', $safe) ?? $safe;
        $safe = preg_replace('/~~(.+?)~~/s', '<del>$1</del>', $safe) ?? $safe;
        $safe = preg_replace('/(?<!\*)\*(?!\s)(.+?)(?<!\s)\*(?!\*)/s', '<em>$1</em>', $safe) ?? $safe;

        return nl2br($safe, false);
    }
}

if (! function_exists('setting')) {
    /**
     * Ambil nilai pengaturan situs. Nilai kosong dari admin tetap dihormati.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        $settings = app()->bound('site.settings') ? app('site.settings') : [];

        return array_key_exists($key, $settings) ? $settings[$key] : $default;
    }
}

if (! function_exists('setting_on')) {
    /**
     * Nilai pengaturan bertipe sakelar (tampil/sembunyi).
     */
    function setting_on(string $key, bool $default = true): bool
    {
        $value = setting($key, null);

        if ($value === null || $value === '') {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}

if (! function_exists('setting_t')) {
    /**
     * Nilai pengaturan sesuai bahasa aktif. Bahasa Inggris memakai key {key}_en
     * dengan cadangan terjemahan default di config/site_en.php.
     */
    function setting_t(string $key, mixed $default = null): mixed
    {
        if (app()->getLocale() !== 'en') {
            return setting($key, $default);
        }

        $english = setting($key.'_en');

        if (filled($english)) {
            return $english;
        }

        $schemaDefault = config('site_en.'.$key);

        return $schemaDefault !== null ? $schemaDefault : setting($key, $default);
    }
}

if (! function_exists('media_url')) {
    /**
     * URL tampil untuk gambar. File di bucket privat Supabase (private/...)
     * memakai URL bertanda tangan yang berlaku sementara (7 hari).
     */
    function media_url(?string $path): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            // URL publik Supabase versi lama diarahkan ke bucket privat lewat URL bertanda tangan.
            if (preg_match('#^https?://[^/]+/storage/v1/object/public/.+#', $path)) {
                return \App\Support\ImageUploader::signedUrl($path);
            }

            return $path;
        }

        if (Str::startsWith($path, ['//', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, \App\Support\ImageUploader::PRIVATE_PREFIX)) {
            return \App\Support\ImageUploader::signedUrl($path);
        }

        return asset($path);
    }
}

if (! function_exists('safe_url')) {
    /**
     * Hanya izinkan tautan yang aman untuk atribut href.
     */
    function safe_url(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return $fallback;
        }

        if (Str::startsWith($url, ['#', '/', 'http://', 'https://', 'mailto:', 'tel:'])) {
            return $url;
        }

        return $fallback;
    }
}

if (! function_exists('whatsapp_url')) {
    /**
     * Bangun tautan wa.me dari nomor dan pesan di pengaturan.
     */
    function whatsapp_url(?string $message = null): string
    {
        $number = preg_replace('/\D+/', '', (string) setting('whatsapp_number', ''));

        if ($number === '') {
            return '#kontak';
        }

        if (Str::startsWith($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        $message = $message ?? (string) setting('whatsapp_message', '');

        return 'https://wa.me/'.$number.($message !== '' ? '?text='.rawurlencode($message) : '');
    }
}

if (! function_exists('whatsapp_display')) {
    /**
     * Nomor WhatsApp dalam format +62... untuk ditampilkan.
     */
    function whatsapp_display(): string
    {
        $number = preg_replace('/\D+/', '', (string) setting('whatsapp_number', ''));

        if ($number === '') {
            return '';
        }

        if (Str::startsWith($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        return '+'.$number;
    }
}

if (! function_exists('whatsapp_service_url')) {
    /**
     * Tautan WhatsApp dengan pesan khusus untuk satu layanan.
     */
    function whatsapp_service_url(string $serviceTitle): string
    {
        $base = (string) setting('whatsapp_message', 'Halo Monza Project, saya mau diskusi tentang proyek.');

        return whatsapp_url(rtrim($base, '.').' — '.$serviceTitle.'.');
    }
}

if (! function_exists('initials')) {
    function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = collect($parts)->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');

        return $letters !== '' ? $letters : 'M';
    }
}

if (! function_exists('icon_svg')) {
    /**
     * Kumpulan ikon SVG inline (garis mengikuti currentColor).
     */
    function icon_svg(string $name, string $class = ''): string
    {
        $icons = [
            'sparkles' => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/><path d="M19 15l.7 1.8L21.5 17.5l-1.8.7L19 20l-.7-1.8L16.5 17.5l1.8-.7L19 15z"/><path d="M5 16l.6 1.4L7 18l-1.4.6L5 20l-.6-1.4L3 18l1.4-.6L5 16z"/>',
            'pen' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>',
            'code' => '<path d="m8 6-6 6 6 6"/><path d="m16 6 6 6-6 6"/><path d="m14 4-4 16"/>',
            'smartphone' => '<rect x="6" y="2" width="12" height="20" rx="2.5"/><path d="M11 18h2"/><path d="M10 5h4"/>',
            'bolt' => '<path d="M13 2 4 14h6l-1 8 9-12h-6l1-8z"/>',
            'play' => '<circle cx="12" cy="12" r="9"/><path d="m10 8 6 4-6 4V8z"/>',
            'megaphone' => '<path d="m3 11 18-5v12L3 13v-2z"/><path d="M11 14v5a2 2 0 0 1-4 0v-4"/><path d="M3 11v2"/>',
            'camera' => '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3.5"/>',
            'cpu' => '<rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9.5" y="9.5" width="5" height="5" rx="1"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/>',
            'layout' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 9v12"/>',
            'shopping-bag' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
            'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18 14 14 0 0 1 0-18z"/>',
            'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/>',
            'whatsapp' => '<path fill="currentColor" stroke="none" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.695.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>',
            'instagram' => '<rect x="2.5" y="2.5" width="19" height="19" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"/>',
            'tiktok' => '<path d="M14 3v10.6a4 4 0 1 1-3-3.87"/><path d="M14 3c.4 2.7 2.2 4.5 5 4.8"/>',
            'mail' => '<rect x="2.5" y="4.5" width="19" height="15" rx="2.5"/><path d="m3 7 9 6 9-6"/>',
            'pin' => '<path d="M20 10c0 5.2-8 12-8 12s-8-6.8-8-12a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
            'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
            'arrow-up-right' => '<path d="M7 17 17 7"/><path d="M8 7h9v9"/>',
            'arrow-right' => '<path d="M4 12h16"/><path d="m14 6 6 6-6 6"/>',
            'check' => '<path d="m4.5 12.5 5 5L19.5 6.5"/>',
            'star' => '<path fill="currentColor" stroke="none" d="m12 2.5 2.9 5.9 6.5.95-4.7 4.58 1.1 6.47L12 17.35 6.2 20.4l1.1-6.47L2.6 9.35l6.5-.95L12 2.5z"/>',
            'quote' => '<path fill="currentColor" stroke="none" d="M9.5 5C5.9 5 3 7.8 3 11.4V19h7.4v-7.6H6.7c0-1.8 1.3-3.1 3.1-3.1V5h-.3zm11 0c-3.6 0-6.5 2.8-6.5 6.4V19h7.4v-7.6h-3.7c0-1.8 1.3-3.1 3.1-3.1V5h-.3z"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'image' => '<rect x="3" y="3" width="18" height="18" rx="2.5"/><circle cx="8.5" cy="8.5" r="1.6"/><path d="m21 15-5-5L5 21"/>',
            'music' => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
            'message' => '<path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9 9 0 0 1-3.8-.8L3 21l1.7-4.9A8.3 8.3 0 0 1 3.6 11.5a8.4 8.4 0 0 1 9-8.4 8.4 8.4 0 0 1 8.4 8.4z"/>',
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
            'chevron-left' => '<path d="m14 6-6 6 6 6"/>',
            'chevron-right' => '<path d="m10 6 6 6-6 6"/>',
            'shield' => '<path d="M12 3 4.5 6v5.5c0 4.4 3.1 8.4 7.5 9.5 4.4-1.1 7.5-5.1 7.5-9.5V6L12 3z"/><path d="m8.8 12 2.2 2.2 4.3-4.4"/>',
            'trash' => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/>',
            'edit' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>',
            'logout' => '<path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5"/><path d="M15 8l4 4-4 4M19 12H9"/>',
            'eye' => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
            'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
            'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
            'palette' => '<path d="M12 3a9 9 0 1 0 0 18h1.4a2.4 2.4 0 0 0 0-4.8h-.9a2 2 0 0 1 0-4h2.7A5.8 5.8 0 0 0 12 3z"/><circle cx="7.8" cy="11" r="1" fill="currentColor" stroke="none"/><circle cx="10.5" cy="7.3" r="1" fill="currentColor" stroke="none"/><circle cx="15" cy="7.5" r="1" fill="currentColor" stroke="none"/>',
            'youtube' => '<path fill="currentColor" stroke="none" d="M21.6 7.2a2.6 2.6 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.6 2.6 0 0 0 2.4 7.2 27 27 0 0 0 2 12a27 27 0 0 0 .4 4.8 2.6 2.6 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.6 2.6 0 0 0 1.8-1.8A27 27 0 0 0 22 12a27 27 0 0 0-.4-4.8zM10 15V9l5.2 3L10 15z"/>',
            'facebook' => '<path fill="currentColor" stroke="none" d="M14 8.5V6.8c0-.8.5-1 1-.1h2.5V2.7h-3C11.4 2.7 10 4.9 10 6.6v1.9H7.5V12H10v9h4v-9h2.8l.5-3.5H14z"/>',
            'linkedin' => '<path fill="currentColor" stroke="none" d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3V9zm7 0h3.8v1.7h.1c.5-1 1.8-2 3.8-2 4 0 4.7 2.6 4.7 6V21h-4v-5.5c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9V21h-4V9z"/>',
            'x' => '<path fill="currentColor" stroke="none" d="M17.8 3h3.3l-7.2 8.2L22.4 21h-6.6l-5.2-6.6L4.6 21H1.3l7.7-8.8L1 3h6.8l4.7 6.1L17.8 3zm-1.2 16h1.8L7.4 4.9H5.5L16.6 19z"/>',
            'telegram' => '<path d="M21.5 3.5 2.8 10.7c-1 .4-1 1.8.1 2.1l4.6 1.4 1.7 5.2c.3.9 1.4 1.1 2 .4l2.6-2.7 4.7 3.5c.8.6 1.9.1 2.1-.9l3-14.1c.2-1-.7-1.8-1.6-1.4z"/><path d="m7.6 14.1 10.8-7.9"/>',
            'github' => '<path fill="currentColor" stroke="none" d="M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.9c-2.8.6-3.4-1.3-3.4-1.3-.4-1.1-1.1-1.4-1.1-1.4-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.3 1.1 2.9.8.1-.6.3-1.1.6-1.3-2.2-.3-4.6-1.1-4.6-5 0-1.1.4-2 1-2.7-.1-.3-.4-1.3.1-2.7 0 0 .8-.3 2.8 1a9.4 9.4 0 0 1 5 0c1.9-1.3 2.8-1 2.8-1 .5 1.4.2 2.4.1 2.7.6.7 1 1.6 1 2.7 0 3.9-2.4 4.7-4.6 5 .4.3.7.9.7 1.8v2.7c0 .3.2.6.7.5A10 10 0 0 0 12 2z"/>',
            'link' => '<path d="M10 13a5 5 0 0 0 7.1 0l2.4-2.4a5 5 0 0 0-7.1-7.1L11 4.9"/><path d="M14 11a5 5 0 0 0-7.1 0l-2.4 2.4a5 5 0 0 0 7.1 7.1l1.4-1.4"/>',
            'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
            'moon' => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
            'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 5a3.5 3.5 0 0 1 0 6.8"/><path d="M18.5 14.2A6.5 6.5 0 0 1 21.5 20"/>',
            'activity' => '<path d="M3 12h4l2.5-7 4.5 14 2.5-7H21"/>',
            'arrow-left' => '<path d="M20 12H4"/><path d="m10 6-6 6 6 6"/>',
        ];

        $body = $icons[$name] ?? $icons['sparkles'];
        $class = trim('icon '.$class);

        return '<svg class="'.e($class).'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$body.'</svg>';
    }
}
