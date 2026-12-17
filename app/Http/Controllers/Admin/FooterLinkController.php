<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FooterLinkController extends Controller
{
    public function index(): View
    {
        $links = FooterLink::ordered()->get();

        return view('admin.footer-links.index', compact('links'));
    }

    public function create(): View
    {
        return view('admin.footer-links.form', [
            'link' => new FooterLink(['icon' => 'globe', 'is_active' => true, 'sort_order' => (int) FooterLink::max('sort_order') + 1]),
            'icons' => config('site.footer_icons', []),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        FooterLink::create($data);

        return redirect()->route('admin.footer-links.index')->with('status', 'Menu footer berhasil ditambahkan.');
    }

    public function edit(FooterLink $footerLink): View
    {
        return view('admin.footer-links.form', [
            'link' => $footerLink,
            'icons' => config('site.footer_icons', []),
        ]);
    }

    public function update(Request $request, FooterLink $footerLink): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $footerLink->update($data);

        return redirect()->route('admin.footer-links.index')->with('status', 'Menu footer berhasil diperbarui.');
    }

    public function destroy(FooterLink $footerLink): RedirectResponse
    {
        $footerLink->delete();

        return redirect()->route('admin.footer-links.index')->with('status', 'Menu footer berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:80', 'not_regex:/^\s*(javascript|data|vbscript):/i'],
            'label_en' => ['nullable', 'string', 'max:80', 'not_regex:/^\s*(javascript|data|vbscript):/i'],
            'url' => ['required', 'string', 'max:255', 'regex:/^(https?:\/\/|mailto:|tel:|\/|#)/i'],
            'icon' => ['required', 'string', Rule::in(array_keys(config('site.footer_icons', [])))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'url.regex' => 'Tautan harus diawali https://, http://, mailto:, tel:, / atau #.',
        ], [
            'label' => 'label',
            'label_en' => 'label bahasa Inggris',
            'url' => 'tautan',
            'icon' => 'ikon',
            'sort_order' => 'urutan',
        ]);
    }
}
