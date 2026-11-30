<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateApplicationStatusRequest;
use App\Models\InternshipApplication;
use App\Models\InternshipVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationSelectionController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();
        $vacancyId = $request->integer('vacancy_id');

        $applications = InternshipApplication::query()
            ->with(['vacancy.division', 'user', 'reviewer'])
            ->when($statusFilter !== '', fn ($query) => $query->where('status', $statusFilter))
            ->when($vacancyId > 0, fn ($query) => $query->where('internship_vacancy_id', $vacancyId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.applications.index', [
            'applications' => $applications,
            'vacancies' => InternshipVacancy::orderBy('title')->get(),
            'statuses' => ApplicationStatus::cases(),
            'statusFilter' => $statusFilter,
            'selectedVacancyId' => $vacancyId,
        ]);
    }

    public function show(InternshipApplication $application): View
    {
        $application->load(['vacancy.division', 'user', 'reviewer']);

        return view('admin.applications.show', [
            'application' => $application,
            'statuses' => ApplicationStatus::cases(),
        ]);
    }

    public function updateStatus(
        UpdateApplicationStatusRequest $request,
        InternshipApplication $application
    ): RedirectResponse {
        $application->update([
            'status' => $request->enum('status', ApplicationStatus::class),
            'review_notes' => $request->input('review_notes'),
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.applications.show', $application)
            ->with('status', 'Status seleksi pendaftaran berhasil diperbarui.');
    }
}
