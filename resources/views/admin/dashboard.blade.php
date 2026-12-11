@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h4 class="fw-bold mb-3">Dashboard Admin</h4>
<div class="row g-3 mb-4">
    @foreach([
        ['Pelamar', $stats['applicants'], 'bi-person-workspace', 'primary'],
        ['Perusahaan', $stats['companies'], 'bi-building', 'success'],
        ['Menunggu Verifikasi', $stats['unverified'], 'bi-hourglass-split', 'warning'],
        ['Lowongan', $stats['vacancies'], 'bi-briefcase', 'info'],
        ['Lamaran', $stats['applications'], 'bi-send', 'danger'],
    ] as [$label, $val, $icon, $color])
        <div class="col-6 col-lg fade-in">
            <div class="card border-0 shadow-sm"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-{{ $color }}-subtle text-{{ $color }}"><i class="bi {{ $icon }}"></i></div>
                <div><div class="fs-4 fw-bold">{{ $val }}</div><small class="text-body-secondary">{{ $label }}</small></div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="fw-bold">Lamaran per status</h6>
            @if(array_sum($chart->all()) > 0)
                <canvas id="statusChart" height="220"></canvas>
            @else
                <p class="text-body-secondary mb-0">Belum ada data lamaran.</p>
            @endif
        </div></div>
    </div>
    @if($stats['unverified'] > 0)
        <div class="col-lg-6">
            <div class="alert alert-warning h-100 d-flex flex-column justify-content-center mb-0">
                <h6 class="fw-bold">{{ $stats['unverified'] }} perusahaan menunggu verifikasi</h6>
                <a href="{{ route('admin.companies') }}" class="btn btn-sm btn-warning align-self-start">Tinjau sekarang</a>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const el = document.getElementById('statusChart');
    if (el) new Chart(el, {
        type: 'doughnut',
        data: {
            labels: @json($labels),
            datasets: [{ data: @json($chart), backgroundColor: ['#6c757d', '#0dcaf0', '#ffc107', '#198754', '#dc3545'] }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endpush
