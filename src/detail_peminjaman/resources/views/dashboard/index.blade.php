@extends('layouts.app')

@section('title', 'Dashboard - POS Peminjaman')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="stat-card bg-gradient-primary">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Barang</div>
                    <div class="stat-value">{{ $totalBarang }}</div>
                </div>
                <i class="bi bi-box-fill stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="stat-card bg-gradient-info">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Kategori</div>
                    <div class="stat-value">{{ $totalKategori }}</div>
                </div>
                <i class="bi bi-tags-fill stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="stat-card bg-gradient-success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Stok Tersedia</div>
                    <div class="stat-value">{{ $totalStok }}</div>
                </div>
                <i class="bi bi-check-circle-fill stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="stat-card bg-gradient-warning">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Peminjaman</div>
                    <div class="stat-value">{{ $totalPeminjaman }}</div>
                </div>
                <i class="bi bi-arrow-left-right stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="stat-card bg-gradient-danger">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Pinjam Aktif</div>
                    <div class="stat-value">{{ $peminjamanAktif }}</div>
                </div>
                <i class="bi bi-clock-fill stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="stat-card bg-gradient-dark">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Barang Tersedia</div>
                    <div class="stat-value">{{ $barangTersedia }}</div>
                </div>
                <i class="bi bi-box-seam-fill stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Peminjaman Terbaru -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Peminjaman Terbaru</span>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Jumlah Item</th>
                                <th>Tgl Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPeminjaman as $pinjam)
                            <tr>
                                <td>
                                    <strong>{{ $pinjam->nama_peminjam }}</strong>
                                    <br><small class="text-muted">oleh: {{ $pinjam->user->username ?? '-' }}</small>
                                </td>
                                <td>{{ $pinjam->jumlah_item }} item</td>
                                <td>{{ $pinjam->tgl_pinjam->format('d M Y') }}</td>
                                <td>
                                    @if($pinjam->tgl_kembali)
                                        <span class="badge bg-success badge-status">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-warning text-dark badge-status">Dipinjam</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mt-2 mb-0">Belum ada peminjaman</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Barang Stok Rendah -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Stok Rendah
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($lowStokBarang as $brg)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div>
                            <strong style="font-size: 0.875rem;">{{ $brg->nama }}</strong>
                            <br><small class="text-muted">{{ $brg->kategori->nama ?? '-' }}</small>
                        </div>
                        <span class="badge {{ $brg->stok <= 0 ? 'bg-danger' : 'bg-warning text-dark' }} badge-status">
                            {{ $brg->stok }} unit
                        </span>
                    </div>
                    @empty
                    <div class="list-group-item text-center py-4 text-muted">
                        <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                        <p class="mt-2 mb-0">Semua stok aman</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
