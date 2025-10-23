@extends('layouts.app')

@section('title', 'Pengelolaan Keuangan')

@section('content')
<div class="container py-4">
    {{-- Header --}}
    <div class="text-center mb-5">
        <h3 class="fw-bold text-success mb-2">
            <i class="bi bi-wallet2"></i> Daftar Transaksi Keuangan
        </h3>
        <p class="text-muted">Kelola uang biar tau uangnya keluar buat apa ajah</p>
    </div>

    {{-- Filter & Search Section --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-body p-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-success">
                        <i class="bi bi-search me-1"></i> Cari Transaksi
                    </label>
                    <input type="text" 
                           class="form-control border-success" 
                           placeholder="Cari keterangan..."
                           style="border-radius: 10px;">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-success">
                        <i class="bi bi-filter me-1"></i> Jenis
                    </label>
                    <select class="form-select border-success" style="border-radius: 10px;">
                        <option selected>Semua</option>
                        <option>Pemasukan</option>
                        <option>Pengeluaran</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-success">
                        <i class="bi bi-calendar3 me-1"></i> Bulan
                    </label>
                    <select class="form-select border-success" style="border-radius: 10px;">
                        <option selected>Semua Bulan</option>
                        <option>Januari</option>
                        <option>Februari</option>
                        <option>Maret</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success w-100 fw-semibold" style="border-radius: 10px;">
                        <i class="bi bi-search"></i> Tampilkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Data Transaksi --}}
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body">
            <h5 class="fw-bold text-success mb-3">
                <i class="bi bi-list-ul me-2"></i> Riwayat Transaksi
            </h5>
            <table class="table table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $dataTransaksi = [
                            ['tanggal' => '2025-10-01', 'keterangan' => 'Gaji Bulanan', 'jenis' => 'Pemasukan', 'jumlah' => 5000000],
                            ['tanggal' => '2025-10-03', 'keterangan' => 'Belanja Bulanan', 'jenis' => 'Pengeluaran', 'jumlah' => 1500000],
                            ['tanggal' => '2025-10-07', 'keterangan' => 'Makan di luar', 'jenis' => 'Pengeluaran', 'jumlah' => 120000],
                            ['tanggal' => '2025-10-10', 'keterangan' => 'Bonus Proyek', 'jenis' => 'Pemasukan', 'jumlah' => 750000],
                            ['tanggal' => '2025-10-15', 'keterangan' => 'Beli Pulsa', 'jenis' => 'Pengeluaran', 'jumlah' => 50000],
                        ];
                    @endphp

                    @foreach ($dataTransaksi as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['tanggal'] }}</td>
                            <td>{{ $item['keterangan'] }}</td>
                            <td>
                                @if ($item['jenis'] == 'Pemasukan')
                                    <span class="badge bg-success">{{ $item['jenis'] }}</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ $item['jenis'] }}</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($item['jumlah'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-left: 5px solid #28a745;">
                <div class="card-body">
                    <h6 class="fw-bold text-success"><i class="bi bi-arrow-down-circle"></i> Total Pemasukan</h6>
                    <p class="fs-5 fw-semibold text-success mb-0">Rp 5.750.000</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-left: 5px solid #ffc107;">
                <div class="card-body">
                    <h6 class="fw-bold text-warning"><i class="bi bi-arrow-up-circle"></i> Total Pengeluaran</h6>
                    <p class="fs-5 fw-semibold text-warning mb-0">Rp 1.670.000</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
