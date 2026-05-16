<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'id_user',
        'nama_peminjam',
        'jumlah_item',
        'tgl_pinjam',
        'tgl_rencana_kembali',
        'tgl_kembali',
    ];

    /**
     * Cek apakah peminjaman sudah melewati batas waktu (terlambat)
     */
    public function getIsTerlambatAttribute(): bool
    {
        if ($this->tgl_kembali !== null) {
            return false; // sudah dikembalikan, tidak terlambat
        }
        if ($this->tgl_rencana_kembali === null) {
            return false; // tidak ada batas waktu
        }
        return now()->startOfDay()->gt($this->tgl_rencana_kembali);
    }

    /**
     * Hitung jumlah hari keterlambatan
     */
    public function getHariTerlambatAttribute(): int
    {
        if (!$this->is_terlambat) {
            return 0;
        }
        return (int) $this->tgl_rencana_kembali->diffInDays(now());
    }

    protected function casts(): array
    {
        return [
            'tgl_pinjam'          => 'date',
            'tgl_rencana_kembali' => 'date',
            'tgl_kembali'         => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_pinjam');
    }
}
