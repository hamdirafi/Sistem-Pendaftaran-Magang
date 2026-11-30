<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\InternshipApplication;
use App\Models\InternshipVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $statusCounts = InternshipApplication::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $summary = [
            'total_applications' => InternshipApplication::count(),
            'pending' => $statusCounts[ApplicationStatus::Pending->value] ?? 0,
            'reviewing' => $statusCounts[ApplicationStatus::Reviewing->value] ?? 0,
            'approved' => $statusCounts[ApplicationStatus::Approved->value] ?? 0,
            'rejected' => $statusCounts[ApplicationStatus::Rejected->value] ?? 0,
        ];

        $byVacancy = InternshipVacancy::query()
            ->with('division')
            ->withCount([
                'applications',
                'applications as approved_count' => fn ($q) => $q->where('status', ApplicationStatus::Approved),
                'applications as pending_count' => fn ($q) => $q->where('status', ApplicationStatus::Pending),
                'applications as rejected_count' => fn ($q) => $q->where('status', ApplicationStatus::Rejected),
            ])
            ->orderByDesc('applications_count')
            ->get();

        $divisionStats = InternshipApplication::query()
            ->join('internship_vacancies', 'internship_applications.internship_vacancy_id', '=', 'internship_vacancies.id')
            ->select(
                'internship_vacancies.division_id',
                DB::raw('count(*) as total_applications'),
                DB::raw('sum(case when internship_applications.status = ? then 1 else 0 end) as approved_applications')
            )
            ->addBinding(ApplicationStatus::Approved->value, 'select')
            ->groupBy('internship_vacancies.division_id')
            ->get()
            ->keyBy('division_id');

        $byDivision = Division::query()
            ->withCount('vacancies')
            ->withCount([
                'vacancies as open_vacancies_count' => fn ($q) => $q->where('status', 'open'),
            ])
            ->get()
            ->map(function (Division $division) use ($divisionStats) {
                $stat = $divisionStats->get($division->id);
                $division->total_applications = (int) ($stat->total_applications ?? 0);
                $division->approved_applications = (int) ($stat->approved_applications ?? 0);

                return $division;
            });

        $applications = InternshipApplication::query()
            ->with(['vacancy.division', 'reviewer'])
            ->latest()
            ->get();

        return view('admin.reports.index', [
            'summary' => $summary,
            'byVacancy' => $byVacancy,
            'byDivision' => $byDivision,
            'applications' => $applications,
        ]);
    }

    public function exportCsv(): StreamedResponse
    {
        $fileName = 'laporan-pendaftaran-magang-'.now()->format('Y-m-d').'.csv';

        $applications = InternshipApplication::query()
            ->with(['vacancy.division', 'reviewer'])
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($applications): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Nama Pelamar',
                'Email',
                'Telepon',
                'Universitas',
                'Jurusan',
                'Semester',
                'Lowongan',
                'Divisi',
                'Status Seleksi',
                'Reviewer',
                'Tanggal Review',
                'Tanggal Daftar',
            ]);

            foreach ($applications as $app) {
                fputcsv($handle, [
                    $app->id,
                    $app->applicant_name,
                    $app->applicant_email,
                    $app->phone,
                    $app->university,
                    $app->major,
                    $app->semester,
                    $app->vacancy?->title ?? '-',
                    $app->vacancy?->division?->name ?? '-',
                    $app->status->label(),
                    $app->reviewer?->name ?? '-',
                    $app->reviewed_at?->format('Y-m-d H:i') ?? '-',
                    $app->created_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
