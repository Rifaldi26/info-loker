@extends('layouts.app')
@section('title', 'Kelola Lowongan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kelola Lowongan</h4>
    <a href="{{ route('company.vacancies.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Pasang Lowongan</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Posisi</th><th>Tipe</th><th>Deadline</th><th>Status</th><th class="text-center">Pelamar</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($vacancies as $v)
                <tr>
                    <td><a href="{{ route('vacancies.show', $v) }}" class="fw-semibold text-decoration-none">{{ $v->title }}</a><div class="small text-body-secondary">{{ $v->location }}</div></td>
                    <td>{{ $v->type }}</td>
                    <td>{{ $v->deadline->format('d/m/Y') }}</td>
                    <td><span class="badge text-bg-{{ $v->status === 'open' ? 'success' : 'secondary' }}">{{ $v->status === 'open' ? 'Dibuka' : 'Ditutup' }}</span></td>
                    <td class="text-center"><a href="{{ route('company.applications.index', $v) }}" class="btn btn-sm btn-outline-primary">{{ $v->applications_count }} <i class="bi bi-people"></i></a></td>
                    <td class="text-end">
                        <a href="{{ route('company.vacancies.edit', $v) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('company.vacancies.destroy', $v) }}" class="d-inline" data-confirm="Lowongan beserta seluruh lamarannya akan dihapus.">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4 text-body-secondary">Belum ada lowongan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $vacancies->links('pagination::bootstrap-5') }}</div>
@endsection
