@extends('layouts.app')

@section('title', 'Buat Peminjaman - POS Peminjaman')
@section('page-title', 'Buat Peminjaman Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-plus-circle me-2"></i>Form Peminjaman Barang
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('peminjaman.store') }}" id="formPeminjaman">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="nama_peminjam" class="form-label">Nama Peminjam <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_peminjam') is-invalid @enderror"
                                   id="nama_peminjam" name="nama_peminjam" value="{{ old('nama_peminjam') }}"
                                   placeholder="Masukkan nama peminjam" required>
                            @error('nama_peminjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tgl_pinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tgl_pinjam') is-invalid @enderror"
                                   id="tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
                            @error('tgl_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="tgl_rencana_kembali" class="form-label">
                                Rencana Tanggal Kembali
                                <span class="text-muted" style="font-weight: 400; font-size: 0.8rem;">(opsional)</span>
                            </label>
                            <input type="date" class="form-control @error('tgl_rencana_kembali') is-invalid @enderror"
                                   id="tgl_rencana_kembali" name="tgl_rencana_kembali"
                                   value="{{ old('tgl_rencana_kembali') }}">
                            @error('tgl_rencana_kembali')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text"><i class="bi bi-info-circle me-1"></i>Digunakan untuk mendeteksi keterlambatan pengembalian.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                        <p class="text-muted small mb-2">Centang barang yang ingin dipinjam</p>

                        @error('barang_ids')
                            <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                        @enderror

                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-hover mb-0" style="font-size: 0.875rem;">
                                <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                                    <tr>
                                        <th style="width: 40px;">
                                            <input type="checkbox" class="form-check-input" id="checkAll">
                                        </th>
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($barangs as $brg)
                                    <tr onclick="toggleCheck(this)" style="cursor: pointer;">
                                        <td>
                                            <input type="checkbox" class="form-check-input barang-check"
                                                   name="barang_ids[]" value="{{ $brg->id }}"
                                                   {{ in_array($brg->id, old('barang_ids', [])) ? 'checked' : '' }}>
                                        </td>
                                        <td><strong>{{ $brg->nama }}</strong></td>
                                        <td>
                                            <span class="badge bg-light text-dark" style="border: 1px solid #e5e7eb;">
                                                {{ $brg->kategori->nama ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fw-bold {{ $brg->stok <= 3 ? 'text-danger' : 'text-success' }}">
                                                {{ $brg->stok }}
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox" style="font-size: 1.5rem;"></i>
                                            <p class="mt-2 mb-0">Tidak ada barang tersedia untuk dipinjam</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-2 p-2 bg-light rounded" style="font-size: 0.85rem;">
                            <i class="bi bi-info-circle me-1 text-primary"></i>
                            <strong id="selectedCount">0</strong> barang dipilih
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Buat Peminjaman
                        </button>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Check all
    document.getElementById('checkAll').addEventListener('change', function() {
        const checks = document.querySelectorAll('.barang-check');
        checks.forEach(c => c.checked = this.checked);
        updateCount();
    });

    // Toggle row click
    function toggleCheck(row) {
        const check = row.querySelector('.barang-check');
        if (event.target.type !== 'checkbox') {
            check.checked = !check.checked;
        }
        updateCount();
    }

    // Update count
    function updateCount() {
        const count = document.querySelectorAll('.barang-check:checked').length;
        document.getElementById('selectedCount').textContent = count;
    }

    // Add change listener to all checkboxes
    document.querySelectorAll('.barang-check').forEach(c => {
        c.addEventListener('change', updateCount);
    });

    // Initial count
    updateCount();
</script>
@endsection
