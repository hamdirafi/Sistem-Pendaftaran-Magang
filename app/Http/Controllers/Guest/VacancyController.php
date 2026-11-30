<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\InternshipApplication;
use App\Models\InternshipVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class VacancyController extends Controller
{
    public function landing(Request $request): View
    {
        $needsMigration = ! Schema::hasTable('internship_vacancies') || ! Schema::hasTable('divisions');

        if ($needsMigration) {
            return view('welcome', [
                'vacancies' => collect(),
                'openCount' => 0,
                'divisionCount' => 0,
                'needsMigration' => true,
            ]);
        }

        $vacancies = InternshipVacancy::query()
            ->with('division')
            ->open()
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', [
            'vacancies' => $vacancies,
            'openCount' => InternshipVacancy::open()->count(),
            'divisionCount' => Division::where('is_active', true)->count(),
            'needsMigration' => false,
        ]);
    }

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $divisionId = $request->integer('division_id');

        $vacancies = InternshipVacancy::query()
            ->with('division')
            ->open()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($divisionId > 0, fn ($query) => $query->where('division_id', $divisionId))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $appliedVacancyIds = $request->user()
            ? InternshipApplication::where('user_id', $request->user()->id)
                ->pluck('internship_vacancy_id')
                ->all()
            : [];

        return view('guest.vacancies.index', [
            'vacancies' => $vacancies,
            'divisions' => Division::where('is_active', true)->orderBy('name')->get(),
            'appliedVacancyIds' => $appliedVacancyIds,
            'search' => $search,
            'selectedDivisionId' => $divisionId,
        ]);
    }

    public function show(Request $request, InternshipVacancy $vacancy): View
    {
        $vacancy->load('division');

        $existingApplication = $request->user()
            ? InternshipApplication::where('user_id', $request->user()->id)
                ->where('internship_vacancy_id', $vacancy->id)
                ->first()
            : null;

        return view('guest.vacancies.show', [
            'vacancy' => $vacancy,
            'existingApplication' => $existingApplication,
        ]);
    }
}
