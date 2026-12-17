<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::ordered()->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['category' => 'Brand & Web', 'is_active' => true, 'sort_order' => (int) Project::max('sort_order') + 1]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['image'] = ImageUploader::store($request->file('image'), 'projects');

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('status', 'Proyek berhasil ditambahkan.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
            'categories' => $this->categories($project->category),
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validated($request, false);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if ($request->hasFile('image')) {
            ImageUploader::delete($project->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'projects');
        } elseif ($request->boolean('remove_image')) {
            ImageUploader::delete($project->image);
            $data['image'] = null;
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('status', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        ImageUploader::delete($project->image);
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Proyek berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $creating): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'category' => ['required', 'string', 'max:60'],
            'client' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'string', 'max:12'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'title_en' => ['nullable', 'string', 'max:140'],
            'category_en' => ['nullable', 'string', 'max:60'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'image.required' => 'Pilih foto untuk proyek ini.',
        ], [
            'title' => 'judul proyek',
            'category' => 'kategori',
            'client' => 'klien',
            'year' => 'tahun',
            'description' => 'deskripsi',
            'image' => 'foto proyek',
            'sort_order' => 'urutan',
        ]);
    }

    /**
     * @return list<string>
     */
    private function categories(?string $extra = null): array
    {
        $defaults = ['Event & Panggung', 'Brand & Web', 'Aplikasi', 'Konten & AI'];

        return collect($defaults)
            ->merge(Project::query()->pluck('category'))
            ->push($extra)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
