<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::withCount('media')->ordered()->get();

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['icon' => 'sparkles', 'is_active' => true, 'sort_order' => (int) Service::max('sort_order') + 1]),
            'icons' => config('site.service_icons', []),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['features'] = $this->parseFeatures($request->input('features'));
        $data['features_en'] = $this->parseFeatures($request->input('features_en'));
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data = $this->applyDiscount($data);

        if ($request->hasFile('image')) {
            $data['image'] = ImageUploader::store($request->file('image'), 'services');
        }

        $service = Service::create($data);
        $this->syncMedia($request, $service);

        return redirect()->route('admin.services.index')->with('status', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        $service->load('media');

        return view('admin.services.form', [
            'service' => $service,
            'icons' => config('site.service_icons', []),
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validated($request);
        $data['features'] = $this->parseFeatures($request->input('features'));
        $data['features_en'] = $this->parseFeatures($request->input('features_en'));
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data = $this->applyDiscount($data);

        if ($request->hasFile('image')) {
            ImageUploader::delete($service->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'services');
        } elseif ($request->boolean('remove_image')) {
            ImageUploader::delete($service->image);
            $data['image'] = null;
        }

        $service->update($data);
        $this->syncMedia($request, $service);

        return redirect()->route('admin.services.index')->with('status', 'Layanan berhasil diperbarui.');
    }

    public function destroyMedia(Service $service, ServiceMedia $media): RedirectResponse
    {
        abort_unless((int) $media->service_id === (int) $service->id, 404);

        if (filled($media->path)) {
            ImageUploader::delete($media->path);
        }
        $media->delete();

        return redirect()->route('admin.services.edit', $service)->with('status', 'Contoh layanan berhasil dihapus.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        foreach ($service->media as $item) {
            if (filled($item->path)) {
                ImageUploader::delete($item->path);
            }
        }
        $service->media()->delete();

        ImageUploader::delete($service->image);
        $service->delete();

        return redirect()->route('admin.services.index')->with('status', 'Layanan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'icon' => ['required', 'string', Rule::in(array_keys(config('site.service_icons', [])))],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:5000'],
            'features' => ['nullable', 'string', 'max:1500'],
            'price_label' => ['nullable', 'string', 'max:80'],
            'price_original' => ['nullable', 'string', 'max:80'],
            'price_discount' => ['nullable', 'string', 'max:80'],
            'discount_label' => ['nullable', 'string', 'max:60'],
            'discount_label_en' => ['nullable', 'string', 'max:60'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'promo_text' => ['nullable', 'string', 'max:160'],
            'promo_text_en' => ['nullable', 'string', 'max:160'],
            'title_en' => ['nullable', 'string', 'max:120'],
            'excerpt_en' => ['nullable', 'string', 'max:500'],
            'description_en' => ['nullable', 'string', 'max:5000'],
            'features_en' => ['nullable', 'string', 'max:1500'],
            'price_label_en' => ['nullable', 'string', 'max:80'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'media_images' => ['nullable', 'array', 'max:8'],
            'media_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'new_image_caption' => ['nullable', 'string', 'max:160'],
            'new_image_caption_en' => ['nullable', 'string', 'max:160'],
            'new_video_url' => ['nullable', 'array', 'max:6'],
            'new_video_url.*' => ['nullable', 'string', 'max:500', 'regex:/^https?:\\/\\//i'],
            'new_video_caption' => ['nullable', 'array'],
            'new_video_caption.*' => ['nullable', 'string', 'max:160'],
            'new_video_caption_en' => ['nullable', 'array'],
            'new_video_caption_en.*' => ['nullable', 'string', 'max:160'],
            'new_video_paths' => ['nullable', 'array', 'max:6'],
            'new_video_paths.*' => ['nullable', 'string', 'max:500', 'regex:#^private/services/[A-Za-z0-9._-]+\\.(mp4|webm)$#'],
            'new_video_files' => ['nullable', 'array', 'max:4'],
            'new_video_files.*' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:49152'],
            'new_video_upload_caption' => ['nullable', 'string', 'max:160'],
            'new_video_upload_caption_en' => ['nullable', 'string', 'max:160'],
            'new_audio_paths' => ['nullable', 'array', 'max:6'],
            'new_audio_paths.*' => ['nullable', 'string', 'max:500', 'regex:#^private/services/[A-Za-z0-9._-]+\\.(mp3|m4a|wav)$#'],
            'new_audio_files' => ['nullable', 'array', 'max:4'],
            'new_audio_files.*' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/mp4,audio/x-m4a,audio/wav,audio/x-wav', 'max:30720'],
            'new_audio_upload_caption' => ['nullable', 'string', 'max:160'],
            'new_audio_upload_caption_en' => ['nullable', 'string', 'max:160'],
            'media_caption' => ['nullable', 'array'],
            'media_caption.*' => ['nullable', 'string', 'max:160'],
            'media_caption_en' => ['nullable', 'array'],
            'media_caption_en.*' => ['nullable', 'string', 'max:160'],
            'media_remove' => ['nullable', 'array'],
            'media_replace' => ['nullable', 'array'],
            'media_replace.*' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm,video/webm,audio/mpeg,audio/mp4,audio/x-m4a,audio/wav,audio/x-wav', 'max:49152'],
            'media_replace_paths' => ['nullable', 'array'],
            'media_replace_paths.*' => ['nullable', 'string', 'max:500', 'regex:#^private/services/[A-Za-z0-9._-]+\\.(mp4|webm|mp3|m4a|wav)$#'],
        ], [
            'new_video_url.*.regex' => 'Tautan video harus diawali http:// atau https://.',
            'new_video_files.*.mimetypes' => 'File video harus MP4 atau WebM.',
            'new_video_files.*.max' => 'Ukuran video maksimal 48 MB.',
            'new_audio_files.*.mimetypes' => 'File audio harus MP3, M4A, atau WAV.',
            'new_audio_files.*.max' => 'Ukuran audio maksimal 30 MB.',
        ], [
            'title' => 'nama layanan',
            'icon' => 'ikon',
            'excerpt' => 'ringkasan',
            'description' => 'deskripsi',
            'features' => 'poin layanan',
            'price_label' => 'label harga',
            'price_original' => 'harga asli',
            'price_discount' => 'harga diskon',
            'discount_label' => 'label diskon',
            'discount_percent' => 'diskon (%)',
            'promo_text' => 'teks promosi',
            'image' => 'gambar layanan',
            'sort_order' => 'urutan',
            'media_images' => 'contoh foto',
            'media_images.*' => 'contoh foto',
            'new_video_url.*' => 'tautan video',
        ]);
    }

    /**
     * Hitung harga diskon otomatis dari harga asli dan persen diskon.
     * Bila persen diskon diisi dan harga asli bisa dibaca, harga diskon dihitung ulang.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function applyDiscount(array $data): array
    {
        // Semua teks harga dirapikan agar memakai awalan Rp.
        foreach (['price_original', 'price_label', 'price_label_en'] as $field) {
            if (isset($data[$field]) && trim((string) $data[$field]) !== '') {
                $data[$field] = Service::formatPriceText((string) $data[$field]);
            }
        }

        $percent = isset($data['discount_percent']) ? (float) $data['discount_percent'] : 0.0;

        if ($percent <= 0) {
            $data['discount_percent'] = null;
            $data['price_discount'] = isset($data['price_discount']) && trim((string) $data['price_discount']) !== ''
                ? Service::formatPriceText((string) $data['price_discount'])
                : null;

            return $data;
        }

        $original = Service::parseMoney($data['price_original'] ?? null);

        if ($original !== null && $original > 0) {
            $data['price_discount'] = Service::formatRupiah($original * (1 - $percent / 100));
        } elseif (isset($data['price_discount']) && trim((string) $data['price_discount']) !== '') {
            $data['price_discount'] = Service::formatPriceText((string) $data['price_discount']);
        }

        return $data;
    }

    /**
     * Simpan perubahan contoh layanan (foto & video) milik satu layanan.
     */
    private function syncMedia(Request $request, Service $service): void
    {
        $captions = (array) $request->input('media_caption', []);
        $captionsEn = (array) $request->input('media_caption_en', []);
        $removes = array_map('intval', (array) $request->input('media_remove', []));

        foreach ($service->media()->get() as $item) {
            if (in_array($item->id, $removes, true)) {
                if (filled($item->path)) {
                    ImageUploader::delete($item->path);
                }
                $item->delete();

                continue;
            }

            $item->caption = trim((string) ($captions[$item->id] ?? $item->caption));
            $item->caption_en = trim((string) ($captionsEn[$item->id] ?? $item->caption_en));

            // Ganti file contoh: unggahan form biasa atau hasil unggah langsung (Supabase).
            $replaceFile = $request->file('media_replace.'.$item->id);
            $replacePath = trim((string) $request->input('media_replace_paths.'.$item->id, ''));

            if ($replaceFile && $replaceFile->isValid()) {
                $mime = (string) $replaceFile->getMimeType();
                $type = str_starts_with($mime, 'video/') ? 'video' : (str_starts_with($mime, 'audio/') ? 'audio' : 'image');
                ImageUploader::delete($item->path);
                $item->path = $type === 'video'
                    ? ImageUploader::storeVideo($replaceFile, 'services')
                    : ($type === 'audio' ? ImageUploader::storeAudio($replaceFile, 'services') : ImageUploader::store($replaceFile, 'services'));
                $item->type = $type;
                $item->url = null;
            } elseif ($replacePath !== '' && preg_match('#^private/services/[A-Za-z0-9._-]+\\.(mp4|webm|mp3|m4a|wav)$#', $replacePath)) {
                $ext = strtolower((string) pathinfo($replacePath, PATHINFO_EXTENSION));
                ImageUploader::delete($item->path);
                $item->path = $replacePath;
                $item->type = in_array($ext, ['mp4', 'webm'], true) ? 'video' : 'audio';
                $item->url = null;
            }

            $item->save();
        }

        $order = (int) $service->media()->max('sort_order');

        $images = $request->file('media_images', []);
        if (is_array($images)) {
            foreach ($images as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                $order++;
                ServiceMedia::create([
                    'service_id' => $service->id,
                    'type' => 'image',
                    'path' => ImageUploader::store($file, 'services'),
                    'caption' => trim((string) $request->input('new_image_caption', '')),
                    'caption_en' => trim((string) $request->input('new_image_caption_en', '')),
                    'sort_order' => $order,
                ]);
            }
        }

        // Video hasil unggah langsung ke Supabase (path sudah tersimpan di hidden input).
        $videoCaption = trim((string) $request->input('new_video_upload_caption', ''));
        $videoCaptionEn = trim((string) $request->input('new_video_upload_caption_en', ''));
        $videoPaths = array_values(array_filter(array_map('strval', (array) $request->input('new_video_paths', []))));
        foreach ($videoPaths as $path) {
            if (! preg_match('#^private/services/[A-Za-z0-9._-]+\.(mp4|webm)$#', $path)) {
                continue;
            }
            $order++;
            ServiceMedia::create([
                'service_id' => $service->id,
                'type' => 'video',
                'path' => $path,
                'caption' => $videoCaption,
                'caption_en' => $videoCaptionEn,
                'sort_order' => $order,
            ]);
        }

        // Fallback: file video dikirim lewat form (tanpa Supabase / JS mati).
        if ($videoPaths === []) {
            $videoFiles = $request->file('new_video_files', []);
            if (is_array($videoFiles)) {
                foreach ($videoFiles as $file) {
                    if (! $file || ! $file->isValid()) {
                        continue;
                    }
                    $order++;
                    ServiceMedia::create([
                        'service_id' => $service->id,
                        'type' => 'video',
                        'path' => ImageUploader::storeVideo($file, 'services'),
                        'caption' => $videoCaption,
                        'caption_en' => $videoCaptionEn,
                        'sort_order' => $order,
                    ]);
                }
            }
        }

        // Audio unggahan (MP3/M4A/WAV).
        $audioCaption = trim((string) $request->input('new_audio_upload_caption', ''));
        $audioCaptionEn = trim((string) $request->input('new_audio_upload_caption_en', ''));
        $audioPaths = array_values(array_filter(array_map('strval', (array) $request->input('new_audio_paths', []))));
        foreach ($audioPaths as $path) {
            if (! preg_match('#^private/services/[A-Za-z0-9._-]+\.(mp3|m4a|wav)$#', $path)) {
                continue;
            }
            $order++;
            ServiceMedia::create([
                'service_id' => $service->id,
                'type' => 'audio',
                'path' => $path,
                'caption' => $audioCaption,
                'caption_en' => $audioCaptionEn,
                'sort_order' => $order,
            ]);
        }

        if ($audioPaths === []) {
            $audioFiles = $request->file('new_audio_files', []);
            if (is_array($audioFiles)) {
                foreach ($audioFiles as $file) {
                    if (! $file || ! $file->isValid()) {
                        continue;
                    }
                    $order++;
                    ServiceMedia::create([
                        'service_id' => $service->id,
                        'type' => 'audio',
                        'path' => ImageUploader::storeAudio($file, 'services'),
                        'caption' => $audioCaption,
                        'caption_en' => $audioCaptionEn,
                        'sort_order' => $order,
                    ]);
                }
            }
        }

        $urls = (array) $request->input('new_video_url', []);
        $videoCaptions = (array) $request->input('new_video_caption', []);
        $videoCaptionsEn = (array) $request->input('new_video_caption_en', []);
        foreach ($urls as $index => $url) {
            $url = trim((string) $url);
            if ($url === '' || ! preg_match('#^https?://#i', $url)) {
                continue;
            }
            $order++;
            ServiceMedia::create([
                'service_id' => $service->id,
                'type' => 'video',
                'url' => $url,
                'caption' => trim((string) ($videoCaptions[$index] ?? '')),
                'caption_en' => trim((string) ($videoCaptionsEn[$index] ?? '')),
                'sort_order' => $order,
            ]);
        }
    }

    /**
     * @return list<string>
     */
    private function parseFeatures(?string $text): array
    {
        return Collection::make(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
