<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\UserRole;
use App\Models\Division;
use App\Models\InternshipApplication;
use App\Models\InternshipVacancy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Portal Magang');
    }

    public function test_guest_user_redirects_to_vacancies_after_login(): void
    {
        $guest = User::factory()->guest()->create([
            'email' => 'guest@magang.test',
            'password' => 'password',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => $guest->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('vacancies.index'));
        $this->assertAuthenticatedAs($guest);
    }

    public function test_admin_user_redirects_to_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@magang.test',
            'password' => 'password',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_registration_always_creates_guest_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Calon Magang',
            'email' => 'calon@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('vacancies.index'));

        $user = User::where('email', 'calon@example.test')->firstOrFail();
        $this->assertSame(UserRole::Guest, $user->role);
    }

    public function test_guest_can_view_vacancies_and_create_application_but_cannot_access_admin(): void
    {
        $guest = User::factory()->guest()->create();
        $division = Division::create([
            'code' => 'IT',
            'name' => 'Software Engineering',
            'is_active' => true,
        ]);
        $vacancy = InternshipVacancy::create([
            'division_id' => $division->id,
            'title' => 'Backend Intern',
            'slug' => 'backend-intern',
            'description' => 'Belajar membangun API.',
            'location' => 'Jakarta',
            'quota' => 2,
            'status' => 'open',
        ]);

        $this->actingAs($guest)
            ->get(route('vacancies.index'))
            ->assertStatus(200)
            ->assertSee('Backend Intern');

        $this->actingAs($guest)
            ->get(route('applications.create', ['vacancy' => $vacancy->id]))
            ->assertStatus(200);

        $this->actingAs($guest)
            ->post(route('applications.store'), [
                'internship_vacancy_id' => $vacancy->id,
                'applicant_name' => 'Budi Santoso',
                'applicant_email' => 'budi@example.test',
                'phone' => '08123456789',
                'university' => 'Universitas Nusantara',
                'major' => 'Teknik Informatika',
                'semester' => 6,
                'portfolio_url' => 'https://example.com/portfolio',
                'motivation' => 'Saya ingin belajar pengembangan backend secara profesional.',
            ])
            ->assertRedirect(route('applications.index'));

        $this->assertDatabaseHas('internship_applications', [
            'user_id' => $guest->id,
            'internship_vacancy_id' => $vacancy->id,
            'status' => ApplicationStatus::Pending->value,
        ]);

        $this->actingAs($guest)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($guest)->get(route('admin.divisions.index'))->assertStatus(403);
        $this->actingAs($guest)->get(route('admin.vacancies.index'))->assertStatus(403);
        $this->actingAs($guest)->get(route('admin.applications.index'))->assertStatus(403);
        $this->actingAs($guest)->get(route('admin.reports.index'))->assertStatus(403);
    }

    public function test_admin_has_full_access_to_master_vacancies_selection_and_reports(): void
    {
        $admin = User::factory()->admin()->create();
        $guest = User::factory()->guest()->create();

        $this->actingAs($admin)
            ->post(route('admin.divisions.store'), [
                'code' => 'DATA',
                'name' => 'Data Analytics',
                'description' => 'Divisi pengolahan data',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.divisions.index'));

        $division = Division::where('code', 'DATA')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.vacancies.store'), [
                'division_id' => $division->id,
                'title' => 'Data Analyst Intern',
                'description' => 'Analisis data mingguan.',
                'location' => 'Remote',
                'quota' => 3,
                'status' => 'open',
            ])
            ->assertRedirect(route('admin.vacancies.index'));

        $vacancy = InternshipVacancy::where('slug', 'data-analyst-intern')->firstOrFail();

        $application = InternshipApplication::create([
            'user_id' => $guest->id,
            'internship_vacancy_id' => $vacancy->id,
            'applicant_name' => 'Siti Aminah',
            'applicant_email' => 'siti@example.test',
            'phone' => '08198765432',
            'university' => 'Institut Teknologi',
            'major' => 'Statistika',
            'semester' => 7,
            'motivation' => 'Tertarik mendalam pada analitik data dan pelaporan.',
            'status' => ApplicationStatus::Pending,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.applications.update-status', $application), [
                'status' => ApplicationStatus::Approved->value,
                'review_notes' => 'Lolos seleksi administrasi dan teknis.',
            ])
            ->assertRedirect(route('admin.applications.show', $application));

        $this->assertDatabaseHas('internship_applications', [
            'id' => $application->id,
            'status' => ApplicationStatus::Approved->value,
            'reviewed_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertStatus(200)
            ->assertSee('Siti Aminah');

        $this->actingAs($admin)
            ->get(route('admin.reports.export'))
            ->assertStatus(200);
    }
}
