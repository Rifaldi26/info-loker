<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    private function authorizeOwner(Vacancy $vacancy): void
    {
        abort_unless($vacancy->company_id === auth()->user()->company?->id, 403);
    }

    public function index(Vacancy $vacancy)
    {
        $this->authorizeOwner($vacancy);

        $applications = $vacancy->applications()->with('user')->latest()->get();
        $statuses = Application::STATUSES;

        return view('company.applications.index', compact('vacancy', 'applications', 'statuses'));
    }

    public function update(Request $request, Application $application)
    {
        $this->authorizeOwner($application->vacancy);

        $data = $request->validate([
            'status' => ['required', Rule::in(Application::STATUSES)],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $application->update($data);

        return back()->with('success', "Status {$application->user->name} diubah menjadi {$data['status']}.");
    }

    public function cv(Application $application)
    {
        $this->authorizeOwner($application->vacancy);

        if (! Storage::exists($application->cv_path)) {
            return back()->with('error', 'Berkas CV tidak ditemukan.');
        }

        return Storage::download($application->cv_path, 'CV-' . Str::slug($application->user->name) . '.pdf');
    }
}
