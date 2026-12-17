<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'groups' => config('site.groups', []),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $groups = config('site.groups', []);
        $rules = [];
        $attributes = [];

        foreach ($groups as $group) {
            foreach ($group['fields'] as $key => $field) {
                $attributes[$key] = $field['label'];
                $max = $field['max'] ?? 255;

                $rules[$key] = match ($field['type']) {
                    'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
                    'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
                    'toggle' => ['nullable', 'boolean'],
                    'url' => ['nullable', 'url:http,https', 'max:'.$max],
                    'email' => ['nullable', 'email', 'max:'.$max],
                    'textarea' => ['nullable', 'string', 'max:'.max($max, 5000), 'not_regex:/^\s*(javascript|data|vbscript):/i'],
                    'text' => ['nullable', 'string', 'max:'.max($max, 255), 'not_regex:/^\s*(javascript|data|vbscript):/i'],
                    default => ['nullable', 'string', 'max:255'],
                };

                if ($this->isTranslatable($field)) {
                    $attributes[$key.'_en'] = $field['label'].' (English)';
                    $rules[$key.'_en'] = ['nullable', 'string', 'max:'.max($max, 5000), 'not_regex:/^\s*(javascript|data|vbscript):/i'];
                }
            }
        }

        $rules['whatsapp_number'] = ['nullable', 'string', 'max:25', 'regex:/^[0-9+\-\s()]+$/'];

        $validated = $request->validate($rules, [
            'whatsapp_number.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, atau +.',
        ], $attributes);

        foreach ($groups as $group) {
            foreach ($group['fields'] as $key => $field) {
                if ($field['type'] === 'image') {
                    if ($request->hasFile($key)) {
                        ImageUploader::delete((string) setting($key, ''));
                        $path = ImageUploader::store($request->file($key), $field['folder'] ?? 'settings');
                        Setting::updateOrCreate(['key' => $key], ['value' => $path]);
                    } elseif ($request->boolean('remove_'.$key)) {
                        ImageUploader::delete((string) setting($key, ''));
                        Setting::updateOrCreate(['key' => $key], ['value' => '']);
                    }

                    continue;
                }

                $value = (string) ($validated[$key] ?? '');

                if ($field['type'] === 'toggle') {
                    $value = filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
                }

                if ($key === 'whatsapp_number') {
                    $value = preg_replace('/\D+/', '', $value);
                }

                Setting::updateOrCreate(['key' => $key], ['value' => $value]);

                if ($this->isTranslatable($field)) {
                    Setting::updateOrCreate(['key' => $key.'_en'], ['value' => (string) ($validated[$key.'_en'] ?? '')]);
                }
            }
        }

        app()->forgetInstance('site.settings');

        return redirect()->route('admin.settings.edit')->with('status', 'Tampilan dan konten situs berhasil disimpan.');
    }

    private function isTranslatable(array $field): bool
    {
        return in_array($field['type'] ?? 'text', ['text', 'textarea'], true);
    }
}
