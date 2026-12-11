<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'applicants' => User::where('role', 'applicant')->count(),
            'companies' => Company::count(),
            'unverified' => Company::where('is_verified', false)->count(),
            'vacancies' => Vacancy::count(),
            'applications' => Application::count(),
        ];

        $byStatus = Application::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $chart = collect(Application::STATUSES)->map(fn ($s) => $byStatus[$s] ?? 0)->values();

        return view('admin.dashboard', [
            'stats' => $stats,
            'labels' => Application::STATUSES,
            'chart' => $chart,
        ]);
    }

    public function companies()
    {
        $companies = Company::with('user')->withCount('vacancies')->latest()->paginate(10);

        return view('admin.companies', compact('companies'));
    }

    public function toggleVerify(Company $company)
    {
        $company->update(['is_verified' => ! $company->is_verified]);

        return back()->with('success', $company->is_verified
            ? "{$company->name} telah diverifikasi."
            : "Verifikasi {$company->name} dicabut.");
    }

    public function vacancies()
    {
        $vacancies = Vacancy::with('company')->withCount('applications')->latest()->paginate(10);

        return view('admin.vacancies', compact('vacancies'));
    }

    public function destroyVacancy(Vacancy $vacancy)
    {
        $vacancy->delete();

        return back()->with('success', 'Lowongan dihapus.');
    }
}
