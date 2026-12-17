<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Step;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StepController extends Controller
{
    public function index(): View
    {
        $steps = Step::ordered()->get();

        return view('admin.steps.index', compact('steps'));
    }

    public function create(): View
    {
        return view('admin.steps.form', [
            'step' => new Step(['is_active' => true, 'sort_order' => (int) Step::max('sort_order') + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        Step::create($data);

        return redirect()->route('admin.steps.index')->with('status', 'Langkah kerja berhasil ditambahkan.');
    }

    public function edit(Step $step): View
    {
        return view('admin.steps.form', compact('step'));
    }

    public function update(Request $request, Step $step): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $step->update($data);

        return redirect()->route('admin.steps.index')->with('status', 'Langkah kerja berhasil diperbarui.');
    }

    public function destroy(Step $step): RedirectResponse
    {
        $step->delete();

        return redirect()->route('admin.steps.index')->with('status', 'Langkah kerja berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'title_en' => ['nullable', 'string', 'max:120'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [], [
            'title' => 'judul langkah',
            'description' => 'deskripsi',
            'sort_order' => 'urutan',
        ]);
    }
}
