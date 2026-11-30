<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VacancyRequest;
use App\Models\Division;
use App\Models\InternshipVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VacancyController extends Controller
{
    public function index(): View
    {
        $vacancies = InternshipVacancy::query()
            ->with('division')
            ->withCount('applications')
            ->latest()
            ->paginate(10);

        return view('admin.vacancies.index', [
            'vacancies' => $vacancies,
        ]);
    }

    public function create(): View
    {
        return view('admin.vacancies.form', [
            'vacancy' => new InternshipVacancy(['status' => 'open', 'quota' => 2]),
            'divisions' => Division::orderBy('name')->get(),
        ]);
    }

    public function store(VacancyRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['title']);

        InternshipVacancy::create($data);

        return redirect()->route('admin.vacancies.index')
            ->with('status', 'Lowongan magang berhasil dibuat.');
    }

    public function edit(InternshipVacancy $vacancy): View
    {
        return view('admin.vacancies.form', [
            'vacancy' => $vacancy,
            'divisions' => Division::orderBy('name')->get(),
        ]);
    }

    public function update(VacancyRequest $request, InternshipVacancy $vacancy): RedirectResponse
    {
        $data = $request->validated();

        if ($vacancy->title !== $data['title']) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $vacancy->id);
        }

        $vacancy->update($data);

        return redirect()->route('admin.vacancies.index')
            ->with('status', 'Lowongan magang berhasil diperbarui.');
    }

    public function destroy(InternshipVacancy $vacancy): RedirectResponse
    {
        $vacancy->delete();

        return redirect()->route('admin.vacancies.index')
            ->with('status', 'Lowongan magang berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (
            InternshipVacancy::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
