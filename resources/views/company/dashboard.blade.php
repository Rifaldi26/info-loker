@extends('layouts.app')
@section('title', 'Dashboard Perusahaan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">{{ $company->name }}</h4>
        <small class="text-body-secondary">Dashboard perusahaan</small>
    </div>
    <a href="{{ route('company.vacancies.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Pasang Lowongan</a>
</div>

@unless($company->is_verified)
    <div class="alert alert-warning"><i class="bi bi-hourglass-split me-2"></i>Perusahaan Anda menunggu verifikasi admin. Lowongan baru dapat dipasang setelah terverifikasi.</div>
@endunless

<div class="row g-3 mb-4">
    @foreach([
        ['Total Lowongan', $stats['vacancies'], 'bi-briefcase', 'primary'],
        ['Lowongan Dibuka', $stats['open'], 'bi-unlock', 'success'],
        ['Total Pelamar', $stats['applications'], 'bi-people', 'info'],
        ['Perlu Ditinjau', $stats['pending'], 'bi-hourglass', 'warning'],
    ] as [$label, $val, $icon, $color])
        <div class="col-6 col-lg-3 fade-in">
            <div class="card border-0 shadow-sm"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-{{ $color }}-subtle text-{{ $color }}"><i class="bi {{ $icon }}"></i></div>
                <div><div class="fs-4 fw-bold">{{ $val }}</div><small class="text-body-secondary">{{ $label }}</small></div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent fw-bold">Lamaran terbaru</div>
    <div class="list-group list-group-flush">
        @forelse($recent as $a)
            <a href="{{ route('company.applications.index', $a->vacancy_id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div><span class="fw-semibold">{{ $a->user->name }}</span> <span class="text-body-secondary">melamar</span> {{ $a->vacancy->title }}
                    <div class="small text-body-secondary">{{ $a->created_at->diffForHumans() }}</div></div>
                <span class="badge text-bg-{{ $a->badge }}">{{ $a->status }}</span>
            </a>
        @empty
            <div class="list-group-item text-center text-body-secondary py-4">Belum ada lamaran masuk.</div>
        @endforelse
    </div>
</div>
@endsection
