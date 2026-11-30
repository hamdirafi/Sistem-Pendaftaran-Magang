<?php

use App\Http\Controllers\Admin\ApplicationSelectionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\VacancyController as AdminVacancyController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Guest\ApplicationController;
use App\Http\Controllers\Guest\VacancyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VacancyController::class, 'landing'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:guest,admin'])->group(function (): void {
    Route::get('/lowongan', [VacancyController::class, 'index'])->name('vacancies.index');
    Route::get('/lowongan/{vacancy:slug}', [VacancyController::class, 'show'])->name('vacancies.show');
});

Route::middleware(['auth', 'role:guest'])->group(function (): void {
    Route::get('/pendaftaran', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/pendaftaran/create', [ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/pendaftaran', [ApplicationController::class, 'store'])->name('applications.store');
});
Route::get('/applications', [\App\Http\Controllers\Guest\ApplicationController::class, 'index'])->name('guest.applications.index');
Route::get('/applications/create', [\App\Http\Controllers\Guest\ApplicationController::class, 'create'])->name('guest.applications.create');
Route::post('/applications', [\App\Http\Controllers\Guest\ApplicationController::class, 'store'])->name('guest.applications.store');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('master/divisions', DivisionController::class)
            ->except(['show'])
            ->names('divisions');

        Route::resource('vacancies', AdminVacancyController::class)
            ->except(['show'])
            ->names('vacancies');

        Route::get('/applications', [ApplicationSelectionController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [ApplicationSelectionController::class, 'show'])->name('applications.show');
        Route::patch('/applications/{application}/status', [ApplicationSelectionController::class, 'updateStatus'])->name('applications.update-status');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');

        Route::resource('periods', \App\Http\Controllers\Admin\PeriodController::class);
Route::resource('institutions', \App\Http\Controllers\Admin\InstitutionController::class);
Route::resource('vacancies', \App\Http\Controllers\Admin\VacancyController::class);
    });
