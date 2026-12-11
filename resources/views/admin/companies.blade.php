@extends('layouts.app')
@section('title', 'Verifikasi Perusahaan')
@section('content')
<h4 class="fw-bold mb-3">Perusahaan</h4>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Perusahaan</th><th>Akun</th><th class="text-center">Lowongan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach($companies as $c)
                <tr>
                    <td class="fw-semibold">{{ $c->name }}<div class="small text-body-secondary">{{ $c->address }}</div></td>
                    <td class="small">{{ $c->user->email }}</td>
                    <td class="text-center">{{ $c->vacancies_count }}</td>
                    <td><span class="badge text-bg-{{ $c->is_verified ? 'success' : 'warning' }}">{{ $c->is_verified ? 'Terverifikasi' : 'Menunggu' }}</span></td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('admin.companies.verify', $c) }}"
                              @if($c->is_verified) data-confirm="Verifikasi dicabut, lowongan perusahaan ini tidak tampil publik." @endif>
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $c->is_verified ? 'btn-outline-danger' : 'btn-success' }}">{{ $c->is_verified ? 'Cabut' : 'Verifikasi' }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $companies->links('pagination::bootstrap-5') }}</div>
@endsection
