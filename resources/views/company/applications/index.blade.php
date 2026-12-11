@extends('layouts.app')
@section('title', 'Pelamar - ' . $vacancy->title)
@section('content')
<a href="{{ route('company.vacancies.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali</a>
<h4 class="fw-bold mt-2">Pelamar: {{ $vacancy->title }}</h4>
<p class="text-body-secondary">{{ $applications->count() }} pelamar &middot; deadline {{ $vacancy->deadline->format('d/m/Y') }}</p>

<div class="d-flex flex-wrap gap-2 mb-3">
    <button class="btn btn-sm btn-outline-secondary filter-pill active" data-filter="all">Semua ({{ $applications->count() }})</button>
    @foreach($statuses as $s)
        <button class="btn btn-sm btn-outline-secondary filter-pill" data-filter="{{ $s }}">{{ $s }} ({{ $applications->where('status', $s)->count() }})</button>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Pelamar</th><th>Kontak</th><th>Masuk</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($applications as $a)
                <tr data-status-row="{{ $a->status }}">
                    <td class="fw-semibold">{{ $a->user->name }}</td>
                    <td class="small">{{ $a->user->email }}<br>{{ $a->user->phone ?? '-' }}</td>
                    <td class="small">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                    <td><span class="badge text-bg-{{ $a->badge }}">{{ $a->status }}</span></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#letterModal"
                                data-name="{{ $a->user->name }}" data-letter="{{ $a->cover_letter }}" title="Surat lamaran"><i class="bi bi-envelope"></i></button>
                        <a href="{{ route('company.applications.cv', $a) }}" class="btn btn-sm btn-outline-secondary" title="Unduh CV"><i class="bi bi-file-earmark-pdf"></i></a>
                        <button class="btn btn-sm btn-brand" data-bs-toggle="modal" data-bs-target="#statusModal"
                                data-action="{{ route('company.applications.update', $a) }}" data-name="{{ $a->user->name }}"
                                data-status="{{ $a->status }}" data-note="{{ $a->note }}">Ubah status</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4 text-body-secondary">Belum ada pelamar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content">
            @csrf @method('PATCH')
            <div class="modal-header"><h5 class="modal-title">Ubah status: <span data-name></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Status seleksi</label>
                    <select name="status" class="form-select">@foreach($statuses as $s)<option>{{ $s }}</option>@endforeach</select>
                </div>
                <div>
                    <label class="form-label">Catatan untuk pelamar <small class="text-body-secondary">(opsional)</small></label>
                    <textarea name="note" rows="3" maxlength="500" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-brand">Simpan</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="letterModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Surat lamaran: <span data-name></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body pre-line" data-letter></div>
        </div>
    </div>
</div>
@endsection
