<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\InternshipApplication;
use App\Models\InternshipVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(): View
    {
        $applications = InternshipApplication::with(['vacancy.division', 'vacancy.period', 'institution'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('guest.applications.index', compact('applications'));
    }

    public function create(Request $request): View
    {
        $vacancies = InternshipVacancy::with(['division', 'period'])
            ->open()
            ->orderBy('title')
            ->get();

        $institutions = Institution::orderBy('name')->get();
        $selectedVacancyId = $request->query('vacancy_id');

        return view('guest.applications.create', compact('vacancies', 'institutions', 'selectedVacancyId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'internship_vacancy_id' => ['required', 'exists:internship_vacancies,id'],
            'institution_id' => ['required', 'exists:institutions,id'],
            'major' => ['required', 'string', 'max:255'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'phone' => ['required', 'string', 'max:20'],
            'cv_file' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'notes' => ['nullable', 'string'],
        ]);

        $exists = InternshipApplication::where('user_id', Auth::id())
            ->where('internship_vacancy_id', $validated['internship_vacancy_id'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['internship_vacancy_id' => 'Anda sudah mendaftar pada lowongan ini.'])
                ->withInput();
        }

        $cvPath = $request->file('cv_file')->store('cvs', 'public');

        InternshipApplication::create([
            'user_id' => Auth::id(),
            'internship_vacancy_id' => $validated['internship_vacancy_id'],
            'institution_id' => $validated['institution_id'],
            'major' => $validated['major'],
            'semester' => $validated['semester'],
            'phone' => $validated['phone'],
            'cv_path' => $cvPath,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('applications.index')
            ->with('status', 'Pendaftaran magang berhasil dikirim.');
    }
}