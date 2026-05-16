<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Tampilkan daftar barang
     */
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        // Filter by kategori
        if ($request->filled('kategori')) {
            $query->where('id_kat', $request->kategori);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $barangs = $query->latest()->get();
        $kategoris = Kategori::all();

        return view('barang.index', compact('barangs', 'kategoris'));
    }

    /**
     * Tampilkan form buat barang
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('barang.create', compact('kategoris'));
    }

    /**
     * Simpan barang baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'id_kat' => 'required|exists:kategoris,id',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        Barang::create($request->only('nama', 'stok', 'id_kat', 'status'));

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit barang
     */
    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        return view('barang.edit', compact('barang', 'kategoris'));
    }

    /**
     * Update barang
     */
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'id_kat' => 'required|exists:kategoris,id',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        $barang->update($request->only('nama', 'stok', 'id_kat', 'status'));

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate.');
    }

    /**
     * Hapus barang
     */
    public function destroy(Barang $barang)
    {
        if ($barang->detailPeminjamans()->where('status', 'dipinjam')->count() > 0) {
            return redirect()->route('barang.index')
                ->with('error', 'Barang tidak bisa dihapus karena sedang dipinjam.');
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
