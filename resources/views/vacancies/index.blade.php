@extends('layouts.app')
@section('title', 'Cari Lowongan')
@section('content')
<section class="hero p-4 p-md-5 mb-4 fade-in">
    <h1 class="fw-bold display-6">Request barumu menunggu di Magnolia</h1>
    <p class="mb-4 opacity-75">Papan request ala guild: pilih misi, kirim lamaran, dan pantau statusnya sampai kamu resmi jadi anggota guild.</p>
    <form method="GET" action="{{ route('home') }}" class="row g-2">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari request atau guild..." data-autosubmit>
            </div>
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select" data-autosubmit>
                <option value="">Semua tipe</option>
                @foreach($types as $t)<option value="{{ $t }}" @selected(request('type') === $t)>{{ $t }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                <input name="location" value="{{ request('location') }}" class="form-control" placeholder="Lokasi" data-autosubmit>
            </div>
        </div>
        <div class="col-md-1 d-grid"><a href="{{ route('home') }}" class="btn btn-light" title="Reset"><i class="bi bi-x-lg"></i></a></div>
    </form>
</section>

<p class="text-body-secondary">{{ $vacancies->total() }} lowongan ditemukan</p>

<div class="row g-3">
    @forelse($vacancies as $v)
        <div class="col-md-6 col-lg-4 fade-in">
            <a href="{{ route('vacancies.show', $v) }}" class="text-decoration-none text-body">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body">
                        <div class="d-flex gap-3 mb-3">
                            <div class="avatar">{{ strtoupper(substr($v->company->name, 0, 1)) }}</div>
                            <div>
                                <h6 class="fw-bold mb-0">{{ $v->title }}</h6>
                                <small class="text-body-secondary">{{ $v->company->name }} <i class="bi bi-patch-check-fill text-primary" title="Terverifikasi"></i></small>
                            </div>
                        </div>
                        <div class="small text-body-secondary mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $v->location }}</div>
                        <div class="small text-body-secondary mb-3"><i class="bi bi-cash-stack me-1"></i>{{ $v->salary_range }}</div>
                        <span class="badge text-bg-primary">{{ $v->type }}</span>
                        <span class="badge text-bg-{{ $v->days_left <= 3 ? 'danger' : 'light border' }}">
                            {{ $v->days_left === 0 ? 'Berakhir hari ini' : $v->days_left . ' hari lagi' }}
                        </span>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12 text-center py-5 text-body-secondary">
            <i class="bi bi-inbox display-4"></i>
            <p class="mt-2">Belum ada lowongan yang cocok dengan pencarian Anda.</p>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $vacancies->links('pagination::bootstrap-5') }}</div>
@endsection
