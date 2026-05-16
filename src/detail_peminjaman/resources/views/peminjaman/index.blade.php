@extends('layouts.app')

@section('title', 'Peminjaman - POS Peminjaman')
@section('page-title', 'Manajemen Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Kelola data peminjaman barang</p>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Buat Peminjaman
    </a>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('peminjaman.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label mb-1">Cari Peminjam</label>
                <input type="text" class="form-control form-control-sm" name="search"
                       value="{{ request('search') }}" placeholder="Nama peminjam...">
            </div>
            <div class="col-md-4">
                <label class="form-label mb-1">Status</label>
                <select class="form-select form-select-sm" name="status">
                    <option value="">Semua Status</option>
                    <option value="aktif"     {{ request('status') == 'aktif'     ? 'selected' : '' }}>Aktif (Dipinjam)</option>
                    <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>⚠ Terlambat</option>
                    <option value="selesai"   {{ request('status') == 'selesai'   ? 'selected' : '' }}>Selesai (Dikembalikan)</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary flex-fill">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama Peminjam</th>
                        <th>Operator</th>
                        <th>Jumlah Item</th>
                        <th>Tgl Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $index => $pinjam)
                    <tr class="{{ $pinjam->is_terlambat ? 'table-danger' : '' }}">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $pinjam->nama_peminjam }}</strong>
                            @if($pinjam->is_terlambat)
                                <br><span class="text-danger" style="font-size: 0.75rem;">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Terlambat {{ $pinjam->hari_terlambat }} hari
                                </span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ $pinjam->user->username ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-primary badge-status">{{ $pinjam->jumlah_item }} item</span>
                        </td>
                        <td>{{ $pinjam->tgl_pinjam->format('d M Y') }}</td>
                        <td>
                            @if($pinjam->tgl_rencana_kembali)
                                <span class="{{ $pinjam->is_terlambat ? 'text-danger fw-semibold' : 'text-muted' }}">
                                    {{ $pinjam->tgl_rencana_kembali->format('d M Y') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($pinjam->tgl_kembali)
                                {{ $pinjam->tgl_kembali->format('d M Y') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($pinjam->tgl_kembali)
                                <span class="badge bg-success badge-status">
                                    <i class="bi bi-check-circle-fill me-1"></i>Dikembalikan
                                </span>
                            @elseif($pinjam->is_terlambat)
                                <span class="badge bg-danger badge-status">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Terlambat
                                </span>
                            @else
                                <span class="badge bg-warning text-dark badge-status">
                                    <i class="bi bi-clock-fill me-1"></i>Dipinjam
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('peminjaman.show', $pinjam) }}"
                                   class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                @if(!$pinjam->tgl_kembali)
                                    <button type="button"
                                            class="btn btn-sm btn-success btn-return-quick"
                                            title="Kembalikan Semua"
                                            data-id="{{ $pinjam->id }}"
                                            data-nama="{{ $pinjam->nama_peminjam }}"
                                            data-jumlah="{{ $pinjam->jumlah_item }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#quickReturnModal">
                                        <i class="bi bi-arrow-return-left"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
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

<!-- Modal Return Cepat -->
<div class="modal fade" id="quickReturnModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-body text-center p-4">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #11998e, #38ef7d); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class="bi bi-arrow-return-left text-white" style="font-size: 1.75rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Kembalikan Semua Barang?</h5>
                <p class="text-muted mb-4" style="font-size: 0.9rem;" id="quickReturnDesc">
                    Memuat...
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <form id="quickReturnForm" method="POST" action="">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-lg me-1"></i> Ya, Kembalikan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Isi data modal return cepat saat tombol diklik
    document.querySelectorAll('.btn-return-quick').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id     = this.dataset.id;
            const nama   = this.dataset.nama;
            const jumlah = this.dataset.jumlah;

            document.getElementById('quickReturnDesc').innerHTML =
                `Semua <strong>${jumlah} barang</strong> milik <strong>${nama}</strong> akan dikembalikan dan stok akan dipulihkan.`;

            document.getElementById('quickReturnForm').action =
                `{{ url('/peminjaman') }}/${id}/return`;
        });
    });
</script>
@endsection
