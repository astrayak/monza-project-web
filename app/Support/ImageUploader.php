<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageUploader
{
    /**
     * Simpan gambar unggahan ke public/uploads/{folder} dengan nama acak.
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        $folder = trim(preg_replace('/[^a-z0-9_-]/i', '', $folder), '/') ?: 'misc';
        $dir = public_path('uploads/'.$folder);

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $extension = strtolower((string) $file->extension());
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extension = 'jpg';
        }

        $name = $folder.'-'.date('Ymd-His').'-'.Str::lower(Str::random(8)).'.'.$extension;
        $file->move($dir, $name);

        return 'uploads/'.$folder.'/'.$name;
    }

    /**
     * Hapus hanya file unggahan admin (di dalam public/uploads).
     */
    public static function delete(?string $path): void
    {
        if (! $path || ! Str::startsWith($path, 'uploads/')) {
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
}
