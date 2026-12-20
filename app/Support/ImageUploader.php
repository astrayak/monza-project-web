<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ImageUploader
{
    /**
     * Awalan path untuk file yang tersimpan di bucket Supabase privat.
     * Contoh nilai di database: private/projects/projects-20261217-101010-abcd1234.jpg
     */
    public const PRIVATE_PREFIX = 'private/';

    /** Masa berlaku URL bertanda tangan (detik): 7 hari. */
    private const SIGN_TTL = 604800;

    /** Lama URL bertanda tangan disimpan di cache (detik): 6 hari. */
    private const SIGN_CACHE_TTL = 518400;

    /**
     * Simpan gambar unggahan admin.
     *
     * Jika Supabase Storage sudah diatur (SUPABASE_URL + SUPABASE_SERVICE_ROLE_KEY),
     * gambar disimpan di bucket privat Supabase dan path privatnya yang dikembalikan.
     * Jika belum, gambar disimpan di public/uploads/{folder} seperti sebelumnya.
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        return self::storeFile($file, $folder, ['jpg', 'jpeg', 'png', 'webp'], 'jpg');
    }

    /**
     * Simpan file video unggahan admin (MP4/WebM).
     */
    public static function storeVideo(UploadedFile $file, string $folder): string
    {
        return self::storeFile($file, $folder, ['mp4', 'webm'], 'mp4');
    }

    /**
     * Simpan file audio unggahan admin (MP3/M4A/WAV).
     */
    public static function storeAudio(UploadedFile $file, string $folder): string
    {
        return self::storeFile($file, $folder, ['mp3', 'm4a', 'wav'], 'mp3');
    }

    /**
     * @param  list<string>  $allowed
     */
    private static function storeFile(UploadedFile $file, string $folder, array $allowed, string $default): string
    {
        $folder = trim(preg_replace('/[^a-z0-9_-]/i', '', $folder), '/') ?: 'misc';

        $extension = strtolower((string) ($file->extension() ?: $file->getClientOriginalExtension()));
        if (! in_array($extension, $allowed, true)) {
            $extension = $default;
        }

        $name = $folder.'-'.date('Ymd-His').'-'.Str::lower(Str::random(8)).'.'.$extension;

        if (self::usesSupabase()) {
            self::storeToSupabase($file, $folder.'/'.$name);

            return self::PRIVATE_PREFIX.$folder.'/'.$name;
        }

        $dir = public_path('uploads/'.$folder);

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $file->move($dir, $name);

        return 'uploads/'.$folder.'/'.$name;
    }

    /**
     * URL unggah bertanda tangan Supabase untuk unggahan langsung dari browser.
     *
     * @return array{url: string, token: string}
     */
    public static function createSignedUploadUrl(string $objectPath): array
    {
        $objectPath = ltrim($objectPath, '/');

        $response = Http::withHeaders(self::headers())
            ->timeout(20)
            ->post(self::baseUrl().'/storage/v1/object/upload/sign/'.self::bucket().'/'.self::encodePath($objectPath), (object) []);

        if (! $response->successful()) {
            throw new RuntimeException('Buat URL unggah Supabase gagal (HTTP '.$response->status().'): '.$response->body());
        }

        $url = (string) ($response->json('url') ?? '');
        $token = (string) ($response->json('token') ?? '');

        if ($url === '' || $token === '') {
            throw new RuntimeException('Respons URL unggah Supabase tidak lengkap.');
        }

        if (Str::startsWith($url, ['http://', 'https://'])) {
            $full = $url;
        } elseif (Str::startsWith($url, '/storage/v1/')) {
            $full = self::baseUrl().$url;
        } else {
            $full = self::baseUrl().'/storage/v1/'.ltrim($url, '/');
        }

        return ['url' => $full, 'token' => $token];
    }

    /**
     * Hapus file unggahan admin, baik yang lama (public/uploads), yang tersimpan
     * di bucket privat Supabase, maupun URL publik Supabase versi lama.
     */
    public static function delete(?string $path): void
    {
        $path = trim((string) $path);

        if ($path === '') {
            return;
        }

        $object = self::objectFromPath($path);

        if ($object !== null) {
            if (self::usesSupabase() && $object !== '') {
                try {
                    Http::withHeaders(self::headers())
                        ->timeout(20)
                        ->delete(self::baseUrl().'/storage/v1/object/'.self::bucket().'/'.self::encodePath($object));
                } catch (Throwable $e) {
                    report($e);
                }
            }

            return;
        }

        if (! Str::startsWith($path, 'uploads/')) {
            return;
        }

        $full = public_path($path);
        $uploads = realpath(public_path('uploads'));

        if ($uploads === false) {
            return;
        }

        $real = realpath($full);
        if ($real !== false && Str::startsWith($real, $uploads) && is_file($real)) {
            @unlink($real);
        }
    }

    /**
     * URL bertanda tangan (sementara) untuk file di bucket privat Supabase.
     * Mendukung path privat (private/...) dan URL publik Supabase versi lama.
     */
    public static function signedUrl(?string $path): string
    {
        $path = trim((string) $path);

        if (! self::usesSupabase()) {
            return '';
        }

        $object = self::objectFromPath($path);

        if ($object === null || $object === '') {
            return '';
        }

        static $memory = [];
        if (isset($memory[$object])) {
            return $memory[$object];
        }

        $cacheKey = 'media_signed:'.sha1(self::bucket().'/'.$object);
        $cached = Cache::get($cacheKey);

        if (is_string($cached) && $cached !== '') {
            return $memory[$object] = $cached;
        }

        try {
            $response = Http::withHeaders(self::headers())
                ->timeout(15)
                ->post(self::baseUrl().'/storage/v1/object/sign/'.self::bucket().'/'.self::encodePath($object), [
                    'expiresIn' => self::SIGN_TTL,
                ]);

            if (! $response->successful()) {
                report(new RuntimeException('Buat URL gambar Supabase gagal (HTTP '.$response->status().'): '.$response->body()));

                return $memory[$object] = '';
            }

            $signed = (string) ($response->json('signedURL') ?? $response->json('signedUrl') ?? '');

            if ($signed === '') {
                return $memory[$object] = '';
            }

            if (Str::startsWith($signed, ['http://', 'https://'])) {
                $url = $signed;
            } elseif (Str::startsWith($signed, '/storage/v1/')) {
                $url = self::baseUrl().$signed;
            } else {
                $url = self::baseUrl().'/storage/v1/'.ltrim($signed, '/');
            }

            Cache::put($cacheKey, $url, now()->addSeconds(self::SIGN_CACHE_TTL));

            return $memory[$object] = $url;
        } catch (Throwable $e) {
            report($e);

            return $memory[$object] = '';
        }
    }

    /**
     * Apakah unggahan baru disimpan ke Supabase Storage.
     */
    public static function usesSupabase(): bool
    {
        return self::baseUrl() !== ''
            && (string) config('services.supabase.key') !== ''
            && self::bucket() !== '';
    }

    /**
     * Ambil nama objek di bucket dari path privat atau URL publik Supabase versi lama.
     */
    private static function objectFromPath(string $path): ?string
    {
        if (Str::startsWith($path, self::PRIVATE_PREFIX)) {
            $object = ltrim(substr($path, strlen(self::PRIVATE_PREFIX)), '/');

            return $object !== '' ? $object : null;
        }

        // URL publik Supabase versi lama:
        // https://<ref>.supabase.co/storage/v1/object/public/<bucket>/<folder>/<file>
        if (preg_match('#^https?://[^/]+/storage/v1/object/public/([^/]+)/(.+)$#', $path, $matches)) {
            $bucket = rawurldecode($matches[1]);
            $object = ltrim(rawurldecode($matches[2]), '/');

            if ($object !== '' && ($bucket === self::bucket() || self::bucket() === '')) {
                return $object;
            }
        }

        return null;
    }

    private static function storeToSupabase(UploadedFile $file, string $objectPath): void
    {
        $bucket = self::bucket();
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException('Gagal membaca file gambar yang diunggah.');
        }

        $response = Http::withHeaders(self::headers() + [
            'Content-Type' => $mime,
            'x-upsert' => 'true',
        ])
            ->timeout(30)
            ->withBody($contents, $mime)
            ->post(self::baseUrl().'/storage/v1/object/'.$bucket.'/'.self::encodePath($objectPath));

        if (! $response->successful()) {
            report(new RuntimeException('Unggah Supabase Storage gagal (HTTP '.$response->status().'): '.$response->body()));

            throw new RuntimeException('Gagal mengunggah gambar ke Supabase Storage (HTTP '.$response->status().'). Periksa bucket dan kunci layanan Supabase.');
        }
    }

    private static function encodePath(string $objectPath): string
    {
        return implode('/', array_map('rawurlencode', explode('/', $objectPath)));
    }

    private static function headers(): array
    {
        $key = (string) config('services.supabase.key');

        return [
            'apikey' => $key,
            'Authorization' => 'Bearer '.$key,
        ];
    }

    private static function baseUrl(): string
    {
        return rtrim((string) config('services.supabase.url'), '/');
    }

    private static function bucket(): string
    {
        return trim((string) config('services.supabase.bucket'), '/');
    }
}
