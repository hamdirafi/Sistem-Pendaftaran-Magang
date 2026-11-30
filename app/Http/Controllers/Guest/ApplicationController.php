<?php

namespace App\Http\Controllers\Guest;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guest\StoreApplicationRequest;
use App\Models\InternshipApplication;
use App\Models\InternshipVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = InternshipApplication::query()
            ->with(['vacancy.division'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('guest.applications.index', [
            'applications' => $applications,
        ]);
    }

    public function create(Request $request): View
    {
        $vacancies = InternshipVacancy::query()
            ->with('division')
            ->open()
            ->orderBy('title')
            ->get();

        $selectedVacancyId = $request->integer('vacancy');

        return view('guest.applications.create', [
            'vacancies' => $vacancies,
            'selectedVacancyId' => $selectedVacancyId,
            'user' => $request->user(),
        ]);
    }

    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $user = $request->user();
        $vacancy = InternshipVacancy::findOrFail($request->integer('internship_vacancy_id'));

        if (! $vacancy->isOpen()) {
            return back()
                ->withInput()
                ->withErrors(['internship_vacancy_id' => 'Maaf, lowongan magang ini sudah ditutup atau melewati batas waktu.']);
        }

        $alreadyApplied = InternshipApplication::query()
            ->where('user_id', $user->id)
            ->where('internship_vacancy_id', $vacancy->id)
            ->exists();

        if ($alreadyApplied) {
            return back()
                ->withInput()
                ->withErrors(['internship_vacancy_id' => 'Anda sudah pernah mendaftar pada lowongan ini.']);
        }

        InternshipApplication::create([
            ...$request->validated(),
            'user_id' => $user->id,
            'status' => ApplicationStatus::Pending,
        ]);

        return redirect()->route('applications.index')
            ->with('status', 'Pendaftaran magang berhasil dikirim dan menunggu proses seleksi.');
    }
}
