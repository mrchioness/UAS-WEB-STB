<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $query = StudyProgram::query()->orderBy('sort_order')->orderBy('id');

        if ($search = trim((string) $request->query('q'))) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('accreditation', 'like', "%{$search}%");
        }

        $studyPrograms = $query->paginate(10)->withQueryString();

        return view('admin.programs.index', compact('studyPrograms'));
    }

    public function create(): View
    {
        return view('admin.programs.form', ['program' => new StudyProgram()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = SlugHelper::unique(StudyProgram::class, $data['slug'] ?: $data['name']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        StudyProgram::create($data);

        return redirect()->route('admin.programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $program): View
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, StudyProgram $program): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = SlugHelper::unique(StudyProgram::class, $data['slug'] ?: $data['name'], $program->id);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $program->update($data);

        return redirect()->route('admin.programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $program): RedirectResponse
    {
        $program->delete();

        return redirect()->route('admin.programs.index')->with('status', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180'],
            'degree' => ['required', 'string', 'max:20'],
            'accreditation' => ['required', 'string', 'max:50'],
            'duration' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string'],
            'career_prospects' => ['nullable', 'string', 'max:500'],
            'icon' => ['required', 'in:briefcase,chart,globe,rocket,academic'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'name.required' => 'Nama program studi wajib diisi.',
            'degree.required' => 'Jenjang wajib diisi.',
            'accreditation.required' => 'Akreditasi wajib diisi.',
            'duration.required' => 'Durasi studi wajib diisi.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
        ]);
    }
}
