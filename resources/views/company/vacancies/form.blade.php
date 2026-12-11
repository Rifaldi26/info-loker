@extends('layouts.app')
@section('title', $vacancy ? 'Edit Lowongan' : 'Pasang Lowongan')
@section('content')
@php $v = fn ($f) => old($f, $vacancy?->$f); @endphp
<div class="row justify-content-center fade-in">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">{{ $vacancy ? 'Edit Lowongan' : 'Pasang Lowongan Baru' }}</h4>
                @unless(auth()->user()->company->is_verified)
                    <div class="alert alert-warning">Perusahaan Anda belum diverifikasi, lowongan belum dapat disimpan.</div>
                @endunless
                <form method="POST" action="{{ $vacancy ? route('company.vacancies.update', $vacancy) : route('company.vacancies.store') }}">
                    @csrf
                    @if($vacancy) @method('PUT') @endif
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Judul posisi</label>
                            <input name="title" value="{{ $v('title') }}" class="form-control @error('title') is-invalid @enderror" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tipe</label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                @foreach($types as $t)<option @selected($v('type') === $t)>{{ $t }}</option>@endforeach
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Lokasi</label>
                            <input name="location" value="{{ $v('location') }}" class="form-control @error('location') is-invalid @enderror" required>
                            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Deadline</label>
                            <input type="date" name="deadline" value="{{ $vacancy ? old('deadline', $vacancy->deadline->format('Y-m-d')) : old('deadline') }}" class="form-control @error('deadline') is-invalid @enderror" required>
                            @error('deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="open" @selected($v('status') !== 'closed')>Dibuka</option>
                                <option value="closed" @selected($v('status') === 'closed')>Ditutup</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gaji minimum (Rp) <small class="text-body-secondary">opsional</small></label>
                            <input type="number" min="0" name="salary_min" value="{{ $v('salary_min') }}" class="form-control @error('salary_min') is-invalid @enderror">
                            @error('salary_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gaji maksimum (Rp) <small class="text-body-secondary">opsional</small></label>
                            <input type="number" min="0" name="salary_max" value="{{ $v('salary_max') }}" class="form-control @error('salary_max') is-invalid @enderror">
                            @error('salary_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi pekerjaan</label>
                            <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ $v('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Persyaratan <small class="text-body-secondary">(satu per baris)</small></label>
                            <textarea name="requirements" rows="5" class="form-control @error('requirements') is-invalid @enderror" required>{{ $v('requirements') }}</textarea>
                            @error('requirements')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button class="btn btn-brand"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                        <a href="{{ route('company.vacancies.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
