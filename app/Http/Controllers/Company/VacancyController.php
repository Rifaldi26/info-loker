<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VacancyController extends Controller
{
    private function company()
    {
        return auth()->user()->company;
    }

    private function authorizeOwner(Vacancy $vacancy): void
    {
        abort_unless($vacancy->company_id === $this->company()->id, 403);
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(Vacancy::TYPES)],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'min:0', 'gte:salary_min'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'status' => ['required', 'in:open,closed'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
        ];
    }

    public function dashboard()
    {
        $company = $this->company();
        $vacancyIds = $company->vacancies()->pluck('id');
        $applications = Application::whereIn('vacancy_id', $vacancyIds);

        $stats = [
            'vacancies' => $vacancyIds->count(),
            'open' => $company->vacancies()->where('status', 'open')->count(),
            'applications' => (clone $applications)->count(),
            'pending' => (clone $applications)->where('status', 'Dikirim')->count(),
        ];
        $byStatus = (clone $applications)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $recent = (clone $applications)->with(['user', 'vacancy'])->latest()->take(5)->get();

        return view('company.dashboard', compact('company', 'stats', 'byStatus', 'recent'));
    }

    public function index()
    {
        $vacancies = $this->company()->vacancies()->withCount('applications')->latest()->paginate(10);

        return view('company.vacancies.index', compact('vacancies'));
    }

    public function create()
    {
        return view('company.vacancies.form', ['vacancy' => null, 'types' => Vacancy::TYPES]);
    }

    public function store(Request $request)
    {
        if (! $this->company()->is_verified) {
            return back()->with('error', 'Perusahaan Anda belum diverifikasi admin.')->withInput();
        }

        $this->company()->vacancies()->create($request->validate($this->rules()));

        return redirect()->route('company.vacancies.index')->with('success', 'Lowongan berhasil diposting.');
    }

    public function edit(Vacancy $vacancy)
    {
        $this->authorizeOwner($vacancy);

        return view('company.vacancies.form', ['vacancy' => $vacancy, 'types' => Vacancy::TYPES]);
    }

    public function update(Request $request, Vacancy $vacancy)
    {
        $this->authorizeOwner($vacancy);

        $rules = $this->rules();
        $rules['deadline'] = ['required', 'date']; // saat edit, deadline lama boleh sudah lewat
        $vacancy->update($request->validate($rules));

        return redirect()->route('company.vacancies.index')->with('success', 'Lowongan diperbarui.');
    }

    public function destroy(Vacancy $vacancy)
    {
        $this->authorizeOwner($vacancy);
        $vacancy->delete();

        return back()->with('success', 'Lowongan dihapus.');
    }
}
