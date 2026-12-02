@extends('layouts.app')

@section('title', 'Login - Kost Putra Jaya')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary-custom rounded d-inline-flex align-items-center justify-content-center text-white mb-3" style="width: 56px; height: 56px; font-size: 24px;">
                            <i class="bi bi-building"></i>
                        </div>
                        <h3 class="fw-bold text-primary-custom mb-1">Login</h3>
                        <p class="text-muted small mb-0">Masuk ke area admin atau penghuni.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger small">{{ session('error') }}</div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success small">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" onsubmit="handleLoginSubmit(event)">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Username</label>
                            <input type="text" id="pageLoginUsername" name="username" value="{{ old('username') }}" class="form-control" required placeholder="admin / kode kamar">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small">Password</label>
                            <input type="password" id="pageLoginPassword" name="password" class="form-control" required placeholder="Masukkan password">
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100 py-2">Masuk</button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('landing') }}" class="text-decoration-none small text-muted">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
