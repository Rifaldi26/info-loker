@extends('layouts.app')
@section('title', 'Lamaran Saya')
@section('content')
<h4 class="fw-bold mb-3">Lamaran Saya</h4>
<div class="row g-3">
    @forelse($applications as $a)
        <div class="col-12 fade-in">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex flex-wrap align-items-center gap-3">
                    <div class="avatar">{{ strtoupper(substr($a->vacancy->company->name, 0, 1)) }}</div>
                    <div class="flex-grow-1">
                        <a href="{{ route('vacancies.show', $a->vacancy) }}" class="fw-bold text-decoration-none">{{ $a->vacancy->title }}</a>
                        <div class="small text-body-secondary">{{ $a->vacancy->company->name }} &middot; dikirim {{ $a->created_at->diffForHumans() }}</div>
                        @if($a->note)<div class="small mt-1"><i class="bi bi-chat-left-text text-primary"></i> {{ $a->note }}</div>@endif
                    </div>
                    <span class="badge fs-6 text-bg-{{ $a->badge }}">{{ $a->status }}</span>
                    @if($a->status === 'Dikirim')
                        <form method="POST" action="{{ route('applicant.cancel', $a) }}" data-confirm="Lamaran akan dibatalkan dan CV dihapus.">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Batalkan</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 text-body-secondary">
            <i class="bi bi-send display-4"></i>
            <p class="mt-2">Anda belum melamar pekerjaan apa pun.</p>
            <a href="{{ route('home') }}" class="btn btn-brand">Cari Lowongan</a>
        </div>
    @endforelse
</div>
@endsection
