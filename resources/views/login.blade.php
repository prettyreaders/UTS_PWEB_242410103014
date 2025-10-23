@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="col-11 col-sm-8 col-md-6 col-lg-4">
        <div class="card border-0 shadow-lg animate-card" style="border-radius: 20px; overflow: hidden;">
            {{-- Header with Gradient --}}
            <div class="text-center py-5" 
                 style="background: linear-gradient(135deg, #28a745, #20c997, #ffc107);">
                <div class="mb-3">
                    <i class="bi bi-cash-coin text-white" style="font-size: 4rem;"></i>
                </div>
                <h3 class="fw-bold text-white mb-1">KeuanganKu</h3>
                <p class="text-white opacity-90 mb-0">Kelola Keuangan satset</p>
            </div>

            {{-- Form --}}
            <div class="card-body p-4 p-md-5">
                <h5 class="text-center mb-4 fw-bold text-success">Masuk ke Akun</h5>
                
                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf
                    
                    {{-- Username --}}
                    <div class="mb-4">
                        <label for="username" class="form-label fw-semibold text-success mb-2">
                            <i class="bi bi-person-fill me-1"></i> Username
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-success">
                                <i class="bi bi-person text-success"></i>
                            </span>
                            <input type="text" 
                                   name="username" 
                                   id="username" 
                                   class="form-control border-success focus-ring" 
                                   placeholder="Masukkan username" 
                                   required
                                   autocomplete="username">
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold text-success mb-2">
                            <i class="bi bi-lock-fill me-1"></i> Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-success">
                                <i class="bi bi-lock text-success"></i>
                            </span>
                            <input type="password" 
                                   name="password" 
                                   id="password" 
                                   class="form-control border-success focus-ring" 
                                   placeholder="Masukkan password" 
                                   required
                                   autocomplete="current-password">
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" 
                            class="btn btn-lg w-100 text-white fw-semibold shadow btn-hover"
                            style="background: linear-gradient(135deg, #28a745, #20c997); border: none; border-radius: 10px;">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                    </button>
                </form>

                {{-- Footer Info --}}
                <div class="text-center mt-4">
                    <small class="text-muted">
                        <i class="bi bi-shield-check text-success"></i> 
                        Login aman ngehe
                    </small>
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

    .focus-ring:focus {
        box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25);
        border-color: #28a745 !important;
    }

    .btn-hover {
        transition: all 0.3s ease;
    }

    .btn-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
    }

    .input-group-text {
        transition: all 0.3s ease;
    }

    .form-control:focus + .input-group-text,
    .input-group:focus-within .input-group-text {
        background-color: rgba(40, 167, 69, 0.1) !important;
    }
</style>
@endsection