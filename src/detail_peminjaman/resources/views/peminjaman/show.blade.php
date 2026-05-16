@extends('layouts.app')

@section('title', 'Detail Peminjaman - POS Peminjaman')
@section('page-title', 'Detail Peminjaman')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">

        {{-- Alert terlambat --}}
        @if($peminjaman->is_terlambat)
        <div class="alert alert-danger d-flex align-items-center gap-3 mb-3" style="border-left: 4px solid #dc3545;">
            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
            <div>
                <strong>Peminjaman Terlambat!</strong>
                Batas pengembalian sudah lewat <strong>{{ $peminjaman->hari_terlambat }} hari</strong>
                (Rencana kembali: {{ $peminjaman->tgl_rencana_kembali->format('d M Y') }}).
                Segera proses pengembalian.
            </div>
        </div>
        @endif

        <!-- Info Peminjaman -->
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-info-circle me-2"></i>Informasi Peminjaman</span>
                @if($peminjaman->tgl_kembali)
                    <span class="badge bg-success badge-status">
                        <i class="bi bi-check-circle-fill me-1"></i>Selesai
                    </span>
                @elseif($peminjaman->is_terlambat)
                    <span class="badge bg-danger badge-status">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>Terlambat
                    </span>
                @else
                    <span class="badge bg-warning text-dark badge-status">
                        <i class="bi bi-clock-fill me-1"></i>Sedang Dipinjam
                    </span>
                @endif
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0" style="font-size: 0.875rem;">
                            <tr>
                                <td class="text-muted" style="width: 160px;">ID Peminjaman</td>
                                <td><strong>#{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nama Peminjam</td>
                                <td><strong>{{ $peminjaman->nama_peminjam }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Operator</td>
                                <td>{{ $peminjaman->user->username ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0" style="font-size: 0.875rem;">
                            <tr>
                                <td class="text-muted" style="width: 160px;">Jumlah Item</td>
                                <td>
                                    <span class="badge bg-primary badge-status">{{ $peminjaman->jumlah_item }} item</span>
                                    @php $itemKembali = $peminjaman->detailPeminjamans->where('status','dikembalikan')->count(); @endphp
                                    @if(!$peminjaman->tgl_kembali && $itemKembali > 0)
                                        <span class="badge bg-success badge-status ms-1">{{ $itemKembali }} kembali</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tgl Pinjam</td>
                                <td>{{ $peminjaman->tgl_pinjam->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Rencana Kembali</td>
                                <td>
                                    @if($peminjaman->tgl_rencana_kembali)
                                        <span class="{{ $peminjaman->is_terlambat ? 'text-danger fw-semibold' : '' }}">
                                            {{ $peminjaman->tgl_rencana_kembali->format('d M Y') }}
                                            @if($peminjaman->is_terlambat)
                                                <i class="bi bi-exclamation-triangle-fill ms-1" title="Terlambat"></i>
                                            @endif
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tgl Kembali</td>
                                <td>
                                    @if($peminjaman->tgl_kembali)
                                        <span class="text-success fw-semibold">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            {{ $peminjaman->tgl_kembali->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-warning">Belum dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Barang -->
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box-seam me-2"></i>Detail Barang Dipinjam</span>
                @if(!$peminjaman->tgl_kembali)
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>Klik tombol untuk kembalikan per item
                    </small>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                @if(!$peminjaman->tgl_kembali)
                                    <th style="width: 120px;">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman->detailPeminjamans as $index => $detail)
                            <tr class="{{ $detail->status === 'dikembalikan' ? 'opacity-75' : '' }}">
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $detail->barang->nama }}</strong></td>
                                <td>
                                    <span class="badge bg-light text-dark" style="border: 1px solid #e5e7eb;">
                                        {{ $detail->barang->kategori->nama ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    @if($detail->status === 'dipinjam')
                                        <span class="badge bg-warning text-dark badge-status">
                                            <i class="bi bi-clock-fill me-1"></i>Dipinjam
                                        </span>
                                    @else
                                        <span class="badge bg-success badge-status">
                                            <i class="bi bi-check-circle-fill me-1"></i>Dikembalikan
                                        </span>
                                    @endif
                                </td>
                                @if(!$peminjaman->tgl_kembali)
                                <td>
                                    @if($detail->status === 'dipinjam')
                                        <button type="button"
                                                class="btn btn-sm btn-outline-success btn-return-item"
                                                title="Kembalikan item ini"
                                                data-detail-id="{{ $detail->id }}"
                                                data-nama-barang="{{ $detail->barang->nama }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#returnItemModal">
                                            <i class="bi bi-arrow-return-left me-1"></i>Kembalikan
                                        </button>
                                    @else
                                        <span class="text-success" style="font-size: 0.8rem;">
                                            <i class="bi bi-check-lg me-1"></i>Selesai
                                        </span>
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-2 flex-wrap">
            @if(!$peminjaman->tgl_kembali)
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#returnAllModal">
                    <i class="bi bi-arrow-return-left me-1"></i>
                    Kembalikan Semua ({{ $peminjaman->detailPeminjamans->where('status','dipinjam')->count() }} Item)
                </button>
            @endif
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

<!-- Modal Kembalikan Semua -->
@if(!$peminjaman->tgl_kembali)
<div class="modal fade" id="returnAllModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-body text-center p-4">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #11998e, #38ef7d); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class="bi bi-arrow-return-left text-white" style="font-size: 1.75rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Kembalikan Semua Barang?</h5>
                <p class="text-muted mb-4" style="font-size: 0.9rem;">
                    Semua <strong>{{ $peminjaman->detailPeminjamans->where('status','dipinjam')->count() }} barang</strong>
                    yang masih dipinjam oleh <strong>{{ $peminjaman->nama_peminjam }}</strong>
                    akan dikembalikan dan stok akan dipulihkan.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" action="{{ route('peminjaman.return', $peminjaman) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-lg me-1"></i> Ya, Kembalikan Semua
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Kembalikan Per Item -->
<div class="modal fade" id="returnItemModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-body text-center p-4">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class="bi bi-box-arrow-in-down text-white" style="font-size: 1.75rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Kembalikan Item Ini?</h5>
                <p class="text-muted mb-1" style="font-size: 0.9rem;">
                    Barang: <strong id="returnItemName">-</strong>
                </p>
                <p class="text-muted mb-4" style="font-size: 0.85rem;">
                    Stok barang ini akan bertambah setelah dikembalikan.
                    Jika semua item dikembalikan, peminjaman akan otomatis ditandai selesai.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <form id="returnItemForm" method="POST" action="">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> Ya, Kembalikan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
    // Isi data modal return per item
    document.querySelectorAll('.btn-return-item').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const detailId  = this.dataset.detailId;
            const namaBarang = this.dataset.namaBarang;

            document.getElementById('returnItemName').textContent = namaBarang;
            document.getElementById('returnItemForm').action =
                `{{ url('/peminjaman/' . $peminjaman->id . '/return-item') }}/${detailId}`;
        });
    });
</script>
@endsection
