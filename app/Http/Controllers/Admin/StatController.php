<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatController extends Controller
{
    public function index(): View
    {
        $stats = Stat::ordered()->get();

        return view('admin.stats.index', compact('stats'));
    }

    public function create(): View
    {
        return view('admin.stats.form', [
            'stat' => new Stat(['is_active' => true, 'sort_order' => (int) Stat::max('sort_order') + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        Stat::create($data);

        return redirect()->route('admin.stats.index')->with('status', 'Statistik berhasil ditambahkan.');
    }

    public function edit(Stat $stat): View
    {
        return view('admin.stats.form', compact('stat'));
    }

    public function update(Request $request, Stat $stat): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $stat->update($data);

        return redirect()->route('admin.stats.index')->with('status', 'Statistik berhasil diperbarui.');
    }

    public function destroy(Stat $stat): RedirectResponse
    {
        $stat->delete();

        return redirect()->route('admin.stats.index')->with('status', 'Statistik berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'value' => ['required', 'string', 'max:20'],
            'label' => ['required', 'string', 'max:80'],
            'label_en' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [], [
            'value' => 'nilai statistik',
            'label' => 'label statistik',
            'sort_order' => 'urutan',
        ]);
    }
}
