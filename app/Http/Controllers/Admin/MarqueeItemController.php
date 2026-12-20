<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarqueeItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarqueeItemController extends Controller
{
    public function index(): View
    {
        $items = MarqueeItem::ordered()->get();

        return view('admin.marquee-items.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.marquee-items.form', [
            'item' => new MarqueeItem([
                'is_active' => true,
                'sort_order' => (int) MarqueeItem::max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        MarqueeItem::create($data);

        return redirect()->route('admin.marquee-items.index')->with('status', 'Teks slider berhasil ditambahkan.');
    }

    public function edit(MarqueeItem $marqueeItem): View
    {
        return view('admin.marquee-items.form', [
            'item' => $marqueeItem,
        ]);
    }

    public function update(Request $request, MarqueeItem $marqueeItem): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $marqueeItem->update($data);

        return redirect()->route('admin.marquee-items.index')->with('status', 'Teks slider berhasil diperbarui.');
    }

    public function destroy(MarqueeItem $marqueeItem): RedirectResponse
    {
        $marqueeItem->delete();

        return redirect()->route('admin.marquee-items.index')->with('status', 'Teks slider berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'text' => ['required', 'string', 'max:120', 'not_regex:/^\s*(javascript|data|vbscript):/i'],
            'text_en' => ['nullable', 'string', 'max:120', 'not_regex:/^\s*(javascript|data|vbscript):/i'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [], [
            'text' => 'teks slider',
            'text_en' => 'teks slider bahasa Inggris',
            'sort_order' => 'urutan',
        ]);
    }
}
