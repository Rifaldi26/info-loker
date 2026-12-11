<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicantController extends Controller
{
    public function index(Request $request)
    {
        $applications = $request->user()->applications()
            ->with('vacancy.company')->latest()->get();

        return view('applicant.applications', compact('applications'));
    }

    public function store(Request $request, Vacancy $vacancy)
    {
        if (! $vacancy->isOpen()) {
            return back()->with('error', 'Lowongan ini sudah ditutup.');
        }

        if ($vacancy->applications()->where('user_id', $request->user()->id)->exists()) {
            return back()->with('error', 'Anda sudah melamar lowongan ini.');
        }

        $data = $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'cover_letter' => ['nullable', 'string', 'max:2000'],
        ], [
            'cv.mimes' => 'CV harus berformat PDF.',
            'cv.max' => 'Ukuran CV maksimal 2 MB.',
        ]);

        // Disimpan di disk privat (storage/app/private/cvs), tidak bisa diakses langsung lewat URL.
        $path = $request->file('cv')->store('cvs');

        $vacancy->applications()->create([
            'user_id' => $request->user()->id,
            'cover_letter' => $data['cover_letter'] ?? null,
            'cv_path' => $path,
        ]);

        return redirect()->route('applicant.applications')->with('success', 'Lamaran berhasil dikirim. Semoga sukses!');
    }

    public function destroy(Request $request, Application $application)
    {
        abort_unless($application->user_id === $request->user()->id, 403);

        if ($application->status !== 'Dikirim') {
            return back()->with('error', 'Lamaran yang sudah diproses tidak dapat dibatalkan.');
        }

        Storage::delete($application->cv_path);
        $application->delete();

        return back()->with('success', 'Lamaran dibatalkan.');
    }
}
