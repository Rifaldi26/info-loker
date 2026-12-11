@extends('layouts.app')
@section('title', 'Semua Lowongan')
@section('content')
<h4 class="fw-bold mb-3">Semua Lowongan</h4>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Posisi</th><th>Perusahaan</th><th>Deadline</th><th>Status</th><th class="text-center">Pelamar</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($vacancies as $v)
                <tr>
                    <td><a href="{{ route('vacancies.show', $v) }}" class="fw-semibold text-decoration-none">{{ $v->title }}</a></td>
                    <td>{{ $v->company->name }}</td>
                    <td>{{ $v->deadline->format('d/m/Y') }}</td>
                    <td><span class="badge text-bg-{{ $v->status === 'open' ? 'success' : 'secondary' }}">{{ $v->status === 'open' ? 'Dibuka' : 'Ditutup' }}</span></td>
                    <td class="text-center">{{ $v->applications_count }}</td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('admin.vacancies.destroy', $v) }}" data-confirm="Lowongan dan semua lamarannya akan dihapus permanen.">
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
