<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::query()
            ->orderBy('name')
            ->paginate(10);

        return view('admin.study-programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.study-programs.form', [
            'program' => new StudyProgram,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProgram($request);

        StudyProgram::create($validated);

        return redirect()
            ->route('admin.study_programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', [
            'program' => $studyProgram,
        ]);
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $this->validateProgram($request);

        $studyProgram->update($validated);

        return redirect()
            ->route('admin.study_programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()
            ->route('admin.study_programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProgram(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:100'],
            'accreditation' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string'],
        ], [
            'name.required' => 'Nama program studi wajib diisi.',
            'degree.required' => 'Jenjang/gelar wajib diisi.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
        ]);
    }
}
