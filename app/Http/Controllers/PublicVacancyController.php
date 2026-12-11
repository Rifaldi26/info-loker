<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class PublicVacancyController extends Controller
{
    public function index(Request $request)
    {
        $vacancies = Vacancy::active()->with('company')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$v}%")
                ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$v}%"))))
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->when($request->location, fn ($q, $v) => $q->where('location', 'like', "%{$v}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('vacancies.index', ['vacancies' => $vacancies, 'types' => Vacancy::TYPES]);
    }

    public function show(Vacancy $vacancy)
    {
        $vacancy->load('company');
        $user = auth()->user();

        // Perusahaan belum terverifikasi hanya terlihat oleh pemilik dan admin.
        $canSee = $vacancy->company->is_verified
            || ($user && ($user->role === 'admin' || $user->id === $vacancy->company->user_id));
        abort_unless($canSee, 404);

        $application = $user
            ? Application::where('vacancy_id', $vacancy->id)->where('user_id', $user->id)->first()
            : null;

        return view('vacancies.show', compact('vacancy', 'application'));
    }
}
