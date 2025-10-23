@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    {{-- Header Section --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success mb-2">
            <i class="bi bi-emoji-smile"></i> Selamat Datang, {{ $username }}!
        </h2>
        <p class="text-muted mb-2">Ringkasan uang come and go</p>
        <div class="d-inline-block px-4 py-2 bg-light rounded-pill shadow-sm">
            <small class="text-secondary fw-semibold">
                <i class="bi bi-calendar3 text-success"></i> 
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </small>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="row g-4 mb-5">
        {{-- Saldo --}}
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 card-hover" 
                 style="background: linear-gradient(135deg, #6c757d, #495057); border-radius: 15px;">
                <div class="card-body text-white text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-cash-stack fs-1 opacity-75"></i>
                    </div>
                    <h6 class="text-uppercase mb-2 opacity-90" style="font-size: 0.85rem; letter-spacing: 1px;">
                        Saldo Anda
                    </h6>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($saldo, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>

        {{-- Total Pemasukan --}}
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 card-hover" 
                 style="background: linear-gradient(135deg, #28a745, #20c997); border-radius: 15px;">
                <div class="card-body text-white text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-wallet2 fs-1 opacity-75"></i>
                    </div>
                    <h6 class="text-uppercase mb-2 opacity-90" style="font-size: 0.85rem; letter-spacing: 1px;">
                        Total Pemasukan
                    </h6>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>

        {{-- Total Pengeluaran --}}
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 card-hover" 
                 style="background: linear-gradient(135deg, #ffc107, #ff9800); border-radius: 15px;">
                <div class="card-body text-white text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-cart4 fs-1 opacity-75"></i>
                    </div>
                    <h6 class="text-uppercase mb-2 opacity-90" style="font-size: 0.85rem; letter-spacing: 1px;">
                        Total Pengeluaran
                    </h6>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>

        {{-- Total Transaksi --}}
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 card-hover" 
                 style="background: linear-gradient(135deg, #17a2b8, #138496); border-radius: 15px;">
                <div class="card-body text-white text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-bar-chart-line fs-1 opacity-75"></i>
                    </div>
                    <h6 class="text-uppercase mb-2 opacity-90" style="font-size: 0.85rem; letter-spacing: 1px;">
                        Total Transaksi
                    </h6>
                    <h4 class="fw-bold mb-0">{{ $jumlahTransaksi }} <small>kali</small></h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Transaksi Terbaru --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; overflow: hidden;">
        <div class="card-header text-white py-3" 
             style="background: linear-gradient(135deg, #28a745, #20c997);">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-clock-history me-2"></i>Transaksi Terbaru
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 px-4 text-muted fw-semibold" style="font-size: 0.9rem;">
                                <i class="bi bi-calendar3 me-1"></i> Tanggal
                            </th>
                            <th class="py-3 px-4 text-muted fw-semibold" style="font-size: 0.9rem;">
                                <i class="bi bi-card-text me-1"></i> Keterangan
                            </th>
                            <th class="py-3 px-4 text-muted fw-semibold text-center" style="font-size: 0.9rem;">
                                <i class="bi bi-tags me-1"></i> Jenis
                            </th>
                            <th class="py-3 px-4 text-muted fw-semibold text-end" style="font-size: 0.9rem;">
                                <i class="bi bi-cash me-1"></i> Jumlah
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksiTerbaru as $t)
                        <tr class="border-bottom">
                            <td class="py-3 px-4">
                                <span class="text-secondary">{{ $t['tanggal'] }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="fw-semibold text-dark">{{ $t['keterangan'] }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($t['jenis'] === 'Pemasukan')
                                    <span class="badge bg-success px-3 py-2 rounded-pill">
                                        <i class="bi bi-arrow-up-circle me-1"></i>{{ $t['jenis'] }}
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                        <i class="bi bi-arrow-down-circle me-1"></i>{{ $t['jenis'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-end">
                                <span class="fw-bold {{ $t['jenis'] === 'Pemasukan' ? 'text-success' : 'text-warning' }}">
                                    Rp {{ number_format($t['jumlah'], 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Motivational Quote --}}
    <div class="card border-0 shadow-sm" 
         style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); border-radius: 15px;">
        <div class="card-body text-center py-4">
            <div class="mb-2">
                <i class="bi bi-lightbulb text-warning fs-1"></i>
            </div>
            <p class="mb-0 fw-semibold text-dark" style="font-size: 1.1rem;">
                "Jangan pelit pada diri sendiri, karena semakin pelit semakin miskin."
            </p>
            <small class="text-muted">— awokawok</small>
        </div>
    </div>
</div>

<style>
    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(40, 167, 69, 0.05);
    }
</style>
@endsection