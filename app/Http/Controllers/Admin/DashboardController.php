<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\InternshipApplication;
use App\Models\InternshipVacancy;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'divisions' => Division::count(),
            'vacancies' => InternshipVacancy::count(),
            'open_vacancies' => InternshipVacancy::open()->count(),
            'applications' => InternshipApplication::count(),
            'pending' => InternshipApplication::where('status', ApplicationStatus::Pending)->count(),
            'approved' => InternshipApplication::where('status', ApplicationStatus::Approved)->count(),
        ];

        $recentApplications = InternshipApplication::query()
            ->with(['vacancy.division'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentApplications' => $recentApplications,
        ]);
    }
}
