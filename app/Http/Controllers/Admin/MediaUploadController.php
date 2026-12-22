<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MediaUploadController extends Controller
{
    /**
     * Buat URL unggah bertanda tangan ke Supabase Storage agar file besar
     * (video/audio) bisa dikirim langsung dari browser tanpa lewat batas
     * ukuran body Vercel.
     */
    public function sign(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kind' => ['required', 'string', 'in:video,audio'],
            'filename' => ['required', 'string', 'max:255'],
            'size' => ['required', 'integer', 'min:1'],
        ]);

        $kind = $data['kind'];
        $extension = strtolower(pathinfo($data['filename'], PATHINFO_EXTENSION));

        $allowed = $kind === 'video' ? ['mp4', 'webm'] : ['mp3', 'm4a', 'wav'];
        // Batas aman di bawah limit 50 MB Supabase Storage.
        $maxBytes = $kind === 'video' ? 48 * 1024 * 1024 : 30 * 1024 * 1024;

        if (! in_array($extension, $allowed, true)) {
            return response()->json([
                'message' => $kind === 'video'
                    ? 'Format video harus MP4 atau WebM.'
                    : 'Format audio harus MP3, M4A, atau WAV.',
            ], 422);
        }

        if ((int) $data['size'] > $maxBytes) {
            return response()->json([
                'message' => $kind === 'video'
                    ? 'Ukuran video melebihi batas 48 MB.'
                    : 'Ukuran audio melebihi batas 30 MB.',
            ], 422);
        }

        if (! ImageUploader::usesSupabase()) {
            // Tanpa Supabase, file tetap diunggah lewat form biasa.
            return response()->json(['direct' => false]);
        }

        $name = 'services-'.date('Ymd-His').'-'.Str::lower(Str::random(8)).'.'.$extension;
        // Objek di bucket disimpan tanpa awalan "private/" (sama seperti gambar),
        // sedangkan path di database memakai awalan privat.
        $objectKey = 'services/'.$name;
        $path = ImageUploader::PRIVATE_PREFIX.$objectKey;

        try {
            $signed = ImageUploader::createSignedUploadUrl($objectKey);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Gagal menyiapkan unggahan ke Supabase Storage. Coba lagi.',
            ], 502);
        }

        return response()->json([
            'direct' => true,
            'path' => $path,
            'uploadUrl' => $signed['url'],
            'token' => $signed['token'],
        ]);
    }
}
