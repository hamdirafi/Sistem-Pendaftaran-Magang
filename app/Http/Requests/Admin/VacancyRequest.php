<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VacancyRequest;
use App\Models\Division;
use App\Models\InternshipPeriod;
use App\Models\InternshipVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VacancyController extends Controller
{
    public function index(): View
    {
        $vacancies = InternshipVacancy::query()
            ->with(['division', 'period']) // Memuat relasi Divisi & Periode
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
            'periods' => InternshipPeriod::orderBy('name')->get(), // Kirim Master Periode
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
            'periods' => InternshipPeriod::orderBy('name')->get(), // Kirim Master Periode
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

    public function rules(): array
    {
        return [
            'division_id' => ['required', 'exists:divisions,id'],
            'internship_period_id' => ['required', 'exists:internship_periods,id'], // Tambahkan baris ini
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'quota' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:open,closed'],
            // Pertahankan rule lain yang sudah ada di file aslimu
        ];
    }
}