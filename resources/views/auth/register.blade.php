@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="row justify-content-center fade-in">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1">Buat akun baru</h4>
                <p class="text-body-secondary">Pilih peran Anda lalu lengkapi data.</p>
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row g-2 mb-3">
                        @foreach(['applicant' => ['Pelamar Kerja', 'bi-person-workspace', 'Cari & lamar pekerjaan'], 'company' => ['Perusahaan', 'bi-building', 'Pasang lowongan']] as $val => [$label, $icon, $sub])
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="role" id="role-{{ $val }}" value="{{ $val }}" data-role-toggle {{ old('role', 'applicant') === $val ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary w-100 py-3" for="role-{{ $val }}">
                                    <i class="bi {{ $icon }} fs-3 d-block"></i><span class="fw-semibold">{{ $label }}</span><br><small>{{ $sub }}</small>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('role')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                    <div class="mb-3">
                        <label class="form-label">Nama lengkap</label>
                        <input name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3 d-none" id="companyBox">
                        <label class="form-label">Nama perusahaan</label>
                        <input name="company_name" value="{{ old('company_name') }}" class="form-control @error('company_name') is-invalid @enderror">
                        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label">No. HP <small class="text-body-secondary">(opsional)</small></label>
                            <input name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ulangi password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-brand w-100">Daftar</button>
                </form>
                <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
