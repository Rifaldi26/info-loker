<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Company\ApplicationController as CompanyApplicationController;
use App\Http\Controllers\Company\VacancyController as CompanyVacancyController;
use App\Http\Controllers\PublicVacancyController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [PublicVacancyController::class, 'index'])->name('home');
Route::get('/lowongan/{vacancy}', [PublicVacancyController::class, 'show'])->name('vacancies.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Pelamar
Route::middleware(['auth', 'role:applicant'])->group(function () {
    Route::get('/lamaran-saya', [ApplicantController::class, 'index'])->name('applicant.applications');
    Route::post('/lowongan/{vacancy}/lamar', [ApplicantController::class, 'store'])->name('applicant.apply');
    Route::delete('/lamaran/{application}', [ApplicantController::class, 'destroy'])->name('applicant.cancel');
});

// Perusahaan
Route::prefix('perusahaan')->name('company.')->middleware(['auth', 'role:company'])->group(function () {
    Route::get('/', [CompanyVacancyController::class, 'dashboard'])->name('dashboard');
    Route::resource('lowongan', CompanyVacancyController::class)
        ->parameters(['lowongan' => 'vacancy'])
        ->except('show')
        ->names('vacancies');
    Route::get('/lowongan/{vacancy}/pelamar', [CompanyApplicationController::class, 'index'])->name('applications.index');
    Route::patch('/lamaran/{application}', [CompanyApplicationController::class, 'update'])->name('applications.update');
    Route::get('/lamaran/{application}/cv', [CompanyApplicationController::class, 'cv'])->name('applications.cv');
});

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/perusahaan', [AdminController::class, 'companies'])->name('companies');
    Route::patch('/perusahaan/{company}/verifikasi', [AdminController::class, 'toggleVerify'])->name('companies.verify');
    Route::get('/lowongan', [AdminController::class, 'vacancies'])->name('vacancies');
    Route::delete('/lowongan/{vacancy}', [AdminController::class, 'destroyVacancy'])->name('vacancies.destroy');
});
