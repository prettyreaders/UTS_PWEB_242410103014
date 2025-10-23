@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Profile Card --}}
            <div class="card border-0 shadow-lg animate-card" style="border-radius: 20px; overflow: hidden;">
                {{-- Header dengan Gradient --}}
                <div class="text-center py-5 position-relative" 
                     style="background: linear-gradient(135deg, #28a745, #20c997, #ffc107);">
                    {{-- Avatar --}}
                    <div class="position-relative d-inline-block">
                        <div class="rounded-circle bg-white p-3 shadow-lg d-inline-flex align-items-center justify-content-center"
                             style="width: 120px; height: 120px;">
                            <i class="bi bi-person-circle text-success" style="font-size: 5rem;"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-white mt-3 mb-1">{{ $username }}</h3>
                    <p class="text-white opacity-90 mb-0">
                        <i class="bi bi-star-fill me-1"></i> Member ensiti
                    </p>
                </div>

                {{-- Info Section --}}
                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold text-success mb-4">
                        <i class="bi bi-info-circle me-2"></i> Informasi Akun
                    </h5>

                    {{-- Username --}}
                    <div class="mb-4 p-4 bg-light rounded-3 shadow-sm">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                    <i class="bi bi-person-fill text-success fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <label class="text-muted small mb-1">Username</label>
                                <p class="mb-0 fw-bold text-dark fs-5">{{ $username }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mb-4 p-4 bg-light rounded-3 shadow-sm">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                    <i class="bi bi-envelope-fill text-info fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <label class="text-muted small mb-1">Email</label>
                                <p class="mb-0 fw-bold text-dark fs-5">user@example.com</p>
                            </div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="mb-4 p-4 bg-light rounded-3 shadow-sm">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                    <i class="bi bi-shield-check text-warning fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <label class="text-muted small mb-1">Status Akun</label>
                                <p class="mb-0">
                                    <span class="badge bg-success px-3 py-2 rounded-pill fs-6">
                                        <i class="bi bi-check-circle me-1"></i> Aktif
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex flex-column flex-md-row gap-3 mt-5">
                        <a href="{{ route('dashboard', ['username' => $username]) }}" 
                           class="btn btn-lg btn-warning fw-semibold shadow-sm flex-fill btn-hover"
                           style="border-radius: 10px;">
                            <i class="bi bi-arrow-left-circle me-2"></i> Kembali ke Dashboard
                        </a>
                        <a href="{{ route('login.form') }}" 
                           class="btn btn-lg btn-danger fw-semibold shadow-sm flex-fill btn-hover"
                           style="border-radius: 10px;">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-card {
        animation: slideUp 0.6s ease-out;
    }

    .btn-hover {
        transition: all 0.3s ease;
    }

    .btn-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }
</style>
@endsection