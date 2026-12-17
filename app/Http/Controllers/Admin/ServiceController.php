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

    public function destroy(Service $service): RedirectResponse
    {
        foreach ($service->media as $item) {
            if ($item->type === 'image') {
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
            'new_video_url' => ['nullable', 'array', 'max:6'],
            'new_video_url.*' => ['nullable', 'string', 'max:500', 'regex:/^https?:\\/\\//i'],
            'new_video_caption' => ['nullable', 'array'],
            'new_video_caption.*' => ['nullable', 'string', 'max:160'],
            'media_caption' => ['nullable', 'array'],
            'media_caption.*' => ['nullable', 'string', 'max:160'],
            'media_caption_en' => ['nullable', 'array'],
            'media_caption_en.*' => ['nullable', 'string', 'max:160'],
            'media_remove' => ['nullable', 'array'],
        ], [
            'new_video_url.*.regex' => 'Tautan video harus diawali http:// atau https://.',
        ], [
            'title' => 'nama layanan',
            'icon' => 'ikon',
            'excerpt' => 'ringkasan',
            'description' => 'deskripsi',
            'features' => 'poin layanan',
            'price_label' => 'label harga',
            'image' => 'gambar layanan',
            'sort_order' => 'urutan',
            'media_images' => 'contoh foto',
            'media_images.*' => 'contoh foto',
            'new_video_url.*' => 'tautan video',
        ]);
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
                if ($item->type === 'image') {
                    ImageUploader::delete($item->path);
                }
                $item->delete();

                continue;
            }

            $item->caption = trim((string) ($captions[$item->id] ?? $item->caption));
            $item->caption_en = trim((string) ($captionsEn[$item->id] ?? $item->caption_en));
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
                    'sort_order' => $order,
                ]);
            }
        }

        $urls = (array) $request->input('new_video_url', []);
        $videoCaptions = (array) $request->input('new_video_caption', []);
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
