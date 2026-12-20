<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class TranslationController extends Controller
{
    /**
     * Terjemahkan teks Indonesia ke Inggris untuk mengisi kolom English otomatis.
     */
    public function translate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'texts' => ['required', 'array', 'max:40'],
            'texts.*' => ['nullable', 'string', 'max:5000'],
        ]);

        $results = [];

        foreach ($data['texts'] as $key => $text) {
            $text = (string) ($text ?? '');
            $results[$key] = trim($text) === '' ? '' : $this->translateText($text);
        }

        return response()->json(['translations' => $results]);
    }

    private function translateText(string $text): string
    {
        $cacheKey = 'monza.tr.id-en.'.md5($text);

        $cached = Cache::get($cacheKey);
        if (is_string($cached)) {
            return $cached;
        }

        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [$text];
        $translatedLines = [];

        foreach ($lines as $line) {
            $translatedLines[] = trim($line) === '' ? '' : $this->translateLine(trim($line));
        }

        $result = implode("\n", $translatedLines);
        if ($result === '') {
            $result = $text;
        }

        Cache::put($cacheKey, $result, now()->addDays(7));

        return $result;
    }

    private function translateLine(string $line): string
    {
        $fromGoogle = $this->viaGoogle($line);
        if ($fromGoogle !== null) {
            return $fromGoogle;
        }

        $fromMyMemory = $this->viaMyMemory($line);
        if ($fromMyMemory !== null) {
            return $fromMyMemory;
        }

        return $line;
    }

    private function viaGoogle(string $text): ?string
    {
        try {
            $url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=id&tl=en&dt=t&q='.rawurlencode($text);
            $response = Http::timeout(6)->acceptJson()->get($url);

            if (! $response->successful()) {
                return null;
            }

            $json = $response->json();
            if (! is_array($json) || ! isset($json[0]) || ! is_array($json[0])) {
                return null;
            }

            $out = '';
            foreach ($json[0] as $segment) {
                if (is_array($segment) && isset($segment[0]) && is_string($segment[0])) {
                    $out .= $segment[0];
                }
            }

            return trim($out) !== '' ? trim($out) : null;
        } catch (Throwable) {
            return null;
        }
    }

    private function viaMyMemory(string $text): ?string
    {
        try {
            $url = 'https://api.mymemory.translated.net/get?langpair=id|en&q='.rawurlencode($text);
            $response = Http::timeout(6)->acceptJson()->get($url);

            if (! $response->successful()) {
                return null;
            }

            $translated = $response->json('responseData.translatedText');

            if (! is_string($translated) || trim($translated) === '') {
                return null;
            }

            $translated = html_entity_decode($translated, ENT_QUOTES | ENT_HTML5, 'UTF-8');

            return trim($translated) !== '' ? trim($translated) : null;
        } catch (Throwable) {
            return null;
        }
    }
}
