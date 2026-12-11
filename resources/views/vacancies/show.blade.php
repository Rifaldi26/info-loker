@extends('layouts.app')
@section('title', $vacancy->title)
@section('content')
<a href="{{ route('home') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke daftar</a>
<div class="row g-4 mt-1 fade-in">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex gap-3 mb-3">
                    <div class="avatar">{{ strtoupper(substr($vacancy->company->name, 0, 1)) }}</div>
                    <div>
                        <h3 class="fw-bold mb-0">{{ $vacancy->title }}</h3>
                        <span class="text-body-secondary">{{ $vacancy->company->name }}
                            @if($vacancy->company->is_verified)<i class="bi bi-patch-check-fill text-primary"></i>@endif
                        </span>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="badge text-bg-primary">{{ $vacancy->type }}</span>
                    <span class="badge text-bg-light border"><i class="bi bi-geo-alt"></i> {{ $vacancy->location }}</span>
                    <span class="badge text-bg-light border"><i class="bi bi-cash-stack"></i> {{ $vacancy->salary_range }}</span>
                    <span class="badge text-bg-light border"><i class="bi bi-calendar-event"></i> Deadline {{ $vacancy->deadline->translatedFormat('d F Y') }}</span>
                </div>
                <h6 class="fw-bold">Deskripsi Pekerjaan</h6>
                <p class="pre-line">{{ $vacancy->description }}</p>
                <h6 class="fw-bold">Persyaratan</h6>
                <p class="pre-line mb-0">{{ $vacancy->requirements }}</p>
            </div>
        </div>
        @if($vacancy->company->description)
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">
                    <h6 class="fw-bold">Tentang {{ $vacancy->company->name }}</h6>
                    <p class="mb-0 text-body-secondary">{{ $vacancy->company->description }}</p>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm position-sticky" style="top: 80px">
            <div class="card-body">
                @guest
                    <p>Masuk sebagai pelamar untuk melamar lowongan ini.</p>
                    <a href="{{ route('login') }}" class="btn btn-brand w-100 mb-2">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">Daftar</a>
                @elseif(auth()->user()->role === 'applicant')
                    @if($application)
                        <h6 class="fw-bold">Status lamaran Anda</h6>
                        <span class="badge fs-6 text-bg-{{ $application->badge }}">{{ $application->status }}</span>
                        @if($application->note)<p class="small mt-3 mb-0 text-body-secondary"><i class="bi bi-chat-left-text"></i> {{ $application->note }}</p>@endif
                        <a href="{{ route('applicant.applications') }}" class="btn btn-outline-primary btn-sm w-100 mt-3">Lihat lamaran saya</a>
                    @elseif($vacancy->isOpen())
                        <h6 class="fw-bold mb-3">Lamar sekarang</h6>
                        <form method="POST" action="{{ route('applicant.apply', $vacancy) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">CV (PDF, maks 2 MB)</label>
                                <input type="file" name="cv" accept="application/pdf" class="form-control @error('cv') is-invalid @enderror" data-max-mb="2" data-info="#cvInfo" required>
                                <div id="cvInfo" class="form-text"></div>
                                @error('cv')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Surat lamaran <small class="text-body-secondary">(opsional)</small></label>
                                <textarea name="cover_letter" rows="4" maxlength="2000" class="form-control @error('cover_letter') is-invalid @enderror">{{ old('cover_letter') }}</textarea>
                                @error('cover_letter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button class="btn btn-brand w-100"><i class="bi bi-send me-1"></i>Kirim Lamaran</button>
                        </form>
                    @else
                        <div class="alert alert-secondary mb-0">Lowongan ini sudah ditutup.</div>
                    @endif
                @else
                    <div class="alert alert-info mb-0">Hanya akun pelamar yang dapat melamar.</div>
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
