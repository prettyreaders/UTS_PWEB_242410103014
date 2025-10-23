<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top"
     style="background: linear-gradient(135deg, #28a745, #20c997, #ffc107);">
    <div class="container">
        {{-- Kiri: Nama Website --}}
        <a class="navbar-brand fw-bold d-flex align-items-center" 
           href="{{ route('dashboard', ['username' => request()->query('username')]) }}"
           style="font-size: 1.4rem; letter-spacing: 0.5px;">
            <i class="bi bi-cash-coin me-2 fs-3"></i> 
            <span class="d-none d-sm-inline">KeuanganKu</span>
            <span class="d-inline d-sm-none">KK</span>
        </a>

        {{-- Tombol toggle untuk layar kecil --}}
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Kanan: Menu --}}
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center gap-2">
                <li class="nav-item">
                    <a href="{{ route('dashboard', ['username' => request()->query('username')]) }}"
                       class="nav-link px-3 py-2 rounded-pill transition {{ request()->is('dashboard') ? 'active bg-white text-success fw-semibold shadow-sm' : 'text-white hover-effect' }}">
                       <i class="bi bi-house-door-fill me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pengelolaan', ['username' => request()->query('username')]) }}"
                       class="nav-link px-3 py-2 rounded-pill transition {{ request()->is('pengelolaan') ? 'active bg-white text-success fw-semibold shadow-sm' : 'text-white hover-effect' }}">
                       <i class="bi bi-wallet2 me-1"></i> Pengelolaan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('profile', ['username' => request()->query('username')]) }}"
                       class="nav-link px-3 py-2 rounded-pill transition {{ request()->is('profile') ? 'active bg-white text-success fw-semibold shadow-sm' : 'text-white hover-effect' }}">
                       <i class="bi bi-person-circle me-1"></i> Profil
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .hover-effect:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }
    
    .transition {
        transition: all 0.3s ease;
    }
    
    .navbar-brand:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease;
    }
</style>