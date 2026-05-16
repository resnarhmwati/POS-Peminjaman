<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $totalPeminjaman = Peminjaman::count();
        $barangTersedia = Barang::where('status', 'tersedia')->count();
        $peminjamanAktif = Peminjaman::whereNull('tgl_kembali')->count();
        $totalStok = Barang::sum('stok');

        // Peminjaman terbaru (5 terakhir)
        $recentPeminjaman = Peminjaman::with('user', 'detailPeminjamans.barang')
            ->latest()
            ->take(5)
            ->get();

        // Barang dengan stok rendah
        $lowStokBarang = Barang::with('kategori')
            ->where('stok', '<=', 3)
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalBarang',
            'totalKategori',
            'totalPeminjaman',
            'barangTersedia',
            'peminjamanAktif',
            'totalStok',
            'recentPeminjaman',
            'lowStokBarang'
        ));
    }
}
