<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ImageUploader
{
    /**
     * Simpan gambar unggahan admin.
     *
     * Jika Supabase Storage sudah diatur (SUPABASE_URL + SUPABASE_SERVICE_ROLE_KEY),
     * gambar disimpan di bucket Supabase dan URL publiknya yang dikembalikan.
     * Jika belum, gambar disimpan di public/uploads/{folder} seperti sebelumnya.
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        $folder = trim(preg_replace('/[^a-z0-9_-]/i', '', $folder), '/') ?: 'misc';

        $extension = strtolower((string) $file->extension());
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extension = 'jpg';
        }

        $name = $folder.'-'.date('Ymd-His').'-'.Str::lower(Str::random(8)).'.'.$extension;

        if (self::usesSupabase()) {
            return self::storeToSupabase($file, $folder.'/'.$name);
        }

        $dir = public_path('uploads/'.$folder);

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $file->move($dir, $name);

        return 'uploads/'.$folder.'/'.$name;
    }

    /**
     * Hapus file unggahan admin, baik yang lama (public/uploads) maupun
     * yang tersimpan di Supabase Storage.
     */
    public static function delete(?string $path): void
    {
        $path = trim((string) $path);

        if ($path === '') {
            return;
        }

        // URL publik Supabase Storage:
        // https://<ref>.supabase.co/storage/v1/object/public/<bucket>/<folder>/<file>
        if (preg_match('#^https?://[^/]+/storage/v1/object/public/([^/]+)/(.+)$#', $path, $matches)) {
            $bucket = $matches[1];
            $object = ltrim(rawurldecode($matches[2]), '/');

            if (self::usesSupabase() && $object !== '') {
                try {
                    Http::withHeaders(self::headers())
                        ->timeout(20)
                        ->delete(self::baseUrl().'/storage/v1/object/'.$bucket.'/'.$object);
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
     * Apakah unggahan baru disimpan ke Supabase Storage.
     */
    public static function usesSupabase(): bool
    {
        return self::baseUrl() !== ''
            && (string) config('services.supabase.key') !== ''
            && self::bucket() !== '';
    }

    private static function storeToSupabase(UploadedFile $file, string $objectPath): string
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
            ->post(self::baseUrl().'/storage/v1/object/'.$bucket.'/'.$objectPath);

        if (! $response->successful()) {
            report(new RuntimeException('Unggah Supabase Storage gagal (HTTP '.$response->status().'): '.$response->body()));

            throw new RuntimeException('Gagal mengunggah gambar ke Supabase Storage (HTTP '.$response->status().'). Periksa bucket dan kunci layanan Supabase.');
        }

        return self::baseUrl().'/storage/v1/object/public/'.$bucket.'/'.$objectPath;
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
