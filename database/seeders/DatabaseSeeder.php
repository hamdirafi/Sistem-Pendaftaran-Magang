<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Division;
use App\Models\InternshipVacancy;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@magang.test'],
            [
                'name' => 'Administrator Magang',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'guest@magang.test'],
            [
                'name' => 'Pelamar Guest',
                'password' => Hash::make('password'),
                'role' => UserRole::Guest,
                'email_verified_at' => now(),
            ]
        );

        $itDivision = Division::updateOrCreate(
            ['code' => 'IT-DEV'],
            [
                'name' => 'Software Engineering',
                'description' => 'Pengembangan aplikasi web, API, dan layanan internal perusahaan.',
                'is_active' => true,
            ]
        );

        $uiuxDivision = Division::updateOrCreate(
            ['code' => 'UIUX'],
            [
                'name' => 'Product & UI/UX Design',
                'description' => 'Riset pengguna, wireframing, dan perancangan antarmuka digital.',
                'is_active' => true,
            ]
        );

        $dataDivision = Division::updateOrCreate(
            ['code' => 'DATA'],
            [
                'name' => 'Data & Analytics',
                'description' => 'Pengolahan data operasional, dashboard analitik, dan pelaporan.',
                'is_active' => true,
            ]
        );

        InternshipVacancy::updateOrCreate(
            ['slug' => 'backend-laravel-intern'],
            [
                'division_id' => $itDivision->id,
                'title' => 'Backend Laravel Intern',
                'description' => 'Membantu pengembangan fitur backend berbasis Laravel, perancangan database relasional, dan pengujian API.',
                'requirements' => "Mahasiswa aktif D3/S1 Teknik Informatika atau setara.\nMemahami dasar PHP, Laravel, dan SQL.\nMampu bekerja secara kolaboratif.",
                'location' => 'Jakarta / Hybrid',
                'quota' => 3,
                'start_date' => now()->addWeeks(3)->toDateString(),
                'end_date' => now()->addMonths(4)->toDateString(),
                'deadline' => now()->addWeeks(2)->toDateString(),
                'status' => 'open',
            ]
        );

        InternshipVacancy::updateOrCreate(
            ['slug' => 'ui-ux-design-intern'],
            [
                'division_id' => $uiuxDivision->id,
                'title' => 'UI/UX Design Intern',
                'description' => 'Merancang user flow, wireframe, dan desain sistem komponen untuk aplikasi portal layanan.',
                'requirements' => "Mahasiswa aktif DKV, Sistem Informasi, atau bidang terkait.\nMenguasai Figma dan prinsip aksesibilitas dasar.",
                'location' => 'Remote / Hybrid',
                'quota' => 2,
                'start_date' => now()->addWeeks(3)->toDateString(),
                'end_date' => now()->addMonths(4)->toDateString(),
                'deadline' => now()->addWeeks(2)->toDateString(),
                'status' => 'open',
            ]
        );

        InternshipVacancy::updateOrCreate(
            ['slug' => 'data-analyst-intern'],
            [
                'division_id' => $dataDivision->id,
                'title' => 'Data Analyst Intern',
                'description' => 'Menyiapkan query analisis data, membersihkan dataset, dan menyusun visualisasi laporan mingguan.',
                'requirements' => "Mahasiswa aktif Statistika, Matematika, atau Ilmu Komputer.\nTerbiasa menggunakan SQL dan spreadsheet.",
                'location' => 'Kantor Pusat',
                'quota' => 2,
                'start_date' => now()->addWeeks(3)->toDateString(),
                'end_date' => now()->addMonths(4)->toDateString(),
                'deadline' => now()->addWeeks(2)->toDateString(),
                'status' => 'open',
            ]
        );
    }
}
