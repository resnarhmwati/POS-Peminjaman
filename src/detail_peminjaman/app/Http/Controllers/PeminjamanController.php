<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Tampilkan daftar peminjaman
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with('user', 'detailPeminjamans.barang');

        // Filter status
        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->whereNull('tgl_kembali');
            } elseif ($request->status === 'selesai') {
                $query->whereNotNull('tgl_kembali');
            } elseif ($request->status === 'terlambat') {
                $query->whereNull('tgl_kembali')
                      ->whereNotNull('tgl_rencana_kembali')
                      ->whereDate('tgl_rencana_kembali', '<', now()->toDateString());
            }
        }

        // Search
        if ($request->filled('search')) {
            $query->where('nama_peminjam', 'like', '%' . $request->search . '%');
        }

        $peminjamans = $query->latest()->get();

        return view('peminjaman.index', compact('peminjamans'));
    }

    /**
     * Tampilkan form buat peminjaman
     */
    public function create()
    {
        $barangs = Barang::where('status', 'tersedia')
            ->where('stok', '>', 0)
            ->with('kategori')
            ->get();

        return view('peminjaman.create', compact('barangs'));
    }

    /**
     * Simpan peminjaman baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam'       => 'required|string|max:255',
            'tgl_pinjam'          => 'required|date',
            'tgl_rencana_kembali' => 'nullable|date|after_or_equal:tgl_pinjam',
            'barang_ids'          => 'required|array|min:1',
            'barang_ids.*'        => 'exists:barangs,id',
        ], [
            'tgl_rencana_kembali.after_or_equal' => 'Tanggal rencana kembali harus setelah atau sama dengan tanggal pinjam.',
        ]);

        DB::beginTransaction();

        try {
            // Buat peminjaman
            $peminjaman = Peminjaman::create([
                'id_user'             => auth()->id(),
                'nama_peminjam'       => $request->nama_peminjam,
                'jumlah_item'         => count($request->barang_ids),
                'tgl_pinjam'          => $request->tgl_pinjam,
                'tgl_rencana_kembali' => $request->tgl_rencana_kembali ?: null,
                'tgl_kembali'         => null,
            ]);

            // Buat detail peminjaman & kurangi stok
            foreach ($request->barang_ids as $barangId) {
                $barang = Barang::findOrFail($barangId);

                if ($barang->stok <= 0) {
                    throw new \Exception("Barang '{$barang->nama}' stok habis.");
                }

                DetailPeminjaman::create([
                    'id_pinjam' => $peminjaman->id,
                    'id_barang' => $barangId,
                    'status'    => 'dipinjam',
                ]);

                // Kurangi stok
                $barang->decrement('stok');

                // Update status barang jika stok habis
                if ($barang->fresh()->stok <= 0) {
                    $barang->update(['status' => 'tidak tersedia']);
                }
            }

            DB::commit();

            return redirect()->route('peminjaman.index')
                ->with('success', 'Peminjaman berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat peminjaman: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Tampilkan detail peminjaman
     */
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load('user', 'detailPeminjamans.barang.kategori');
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Proses pengembalian SEMUA barang sekaligus
     */
    public function returnBarang(Peminjaman $peminjaman)
    {
        if ($peminjaman->tgl_kembali !== null) {
            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('error', 'Peminjaman ini sudah dikembalikan.');
        }

        DB::beginTransaction();

        try {
            // Update tanggal kembali
            $peminjaman->update([
                'tgl_kembali' => now()->toDateString(),
            ]);

            // Update status detail & tambah stok barang
            foreach ($peminjaman->detailPeminjamans as $detail) {
                if ($detail->status === 'dipinjam') {
                    $detail->update(['status' => 'dikembalikan']);

                    $barang = $detail->barang;
                    $barang->increment('stok');
                    $barang->update(['status' => 'tersedia']);
                }
            }

            DB::commit();

            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('success', 'Semua barang berhasil dikembalikan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengembalikan barang: ' . $e->getMessage());
        }
    }

    /**
     * Proses pengembalian SATU item (parsial)
     */
    public function returnItem(Peminjaman $peminjaman, DetailPeminjaman $detail)
    {
        // Pastikan detail milik peminjaman ini
        if ($detail->id_pinjam !== $peminjaman->id) {
            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('error', 'Item tidak ditemukan dalam peminjaman ini.');
        }

        if ($detail->status === 'dikembalikan') {
            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('error', 'Item ini sudah dikembalikan.');
        }

        if ($peminjaman->tgl_kembali !== null) {
            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('error', 'Peminjaman ini sudah selesai.');
        }

        DB::beginTransaction();

        try {
            // Update status item
            $detail->update(['status' => 'dikembalikan']);

            // Kembalikan stok
            $barang = $detail->barang;
            $barang->increment('stok');
            $barang->update(['status' => 'tersedia']);

            // Cek apakah SEMUA item sudah dikembalikan
            $peminjaman->load('detailPeminjamans');
            $masihDipinjam = $peminjaman->detailPeminjamans->where('status', 'dipinjam')->count();

            if ($masihDipinjam === 0) {
                // Semua item sudah kembali, tandai peminjaman selesai
                $peminjaman->update(['tgl_kembali' => now()->toDateString()]);
                $message = 'Item dikembalikan. Semua barang telah dikembalikan — peminjaman selesai!';
            } else {
                $message = "Item \"{$barang->nama}\" berhasil dikembalikan. Masih ada {$masihDipinjam} item yang belum dikembalikan.";
            }

            DB::commit();

            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengembalikan item: ' . $e->getMessage());
        }
    }
}
