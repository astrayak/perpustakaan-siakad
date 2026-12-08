<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    // TAMBAHKAN BARIS INI
    protected $table = 'peminjamans';

    protected $fillable = [
        'kode_peminjaman', 'user_id', 'buku_id', 'qr_token',
        'tanggal_pinjam', 'tanggal_jatuh_tempo', 'tanggal_kembali',
        'status', 'diambil_at', 'dikembalikan_at',
        'denda', 'catatan', 'petugas_id', 'denda_dibayar', 'bukti_pembayaran',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_kembali' => 'date',
        'diambil_at' => 'datetime',
        'dikembalikan_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function scanLogs()
    {
        return $this->hasMany(ScanLog::class);
    }

    /**
     * Jumlah hari keterlambatan dihitung per hari penuh setelah jatuh tempo.
     * Satu hari terlewat = satu hari denda.
     */
    public function hariTerlambat(): int
    {
        if (! $this->tanggal_jatuh_tempo || in_array($this->status, ['dikembalikan', 'dibatalkan'], true)) {
            return 0;
        }

        $jatuhTempo = $this->tanggal_jatuh_tempo->copy()->startOfDay();
        $hariIni = now()->startOfDay();

        if ($hariIni->lessThanOrEqualTo($jatuhTempo)) {
            return 0;
        }

        return (int) $jatuhTempo->diffInDays($hariIni);
    }

    /**
     * Denda berjalan memakai tarif harian yang diatur Staff untuk semua buku.
     */
    public function dendaBerjalan(): int
    {
        return $this->hariTerlambat() * Pengaturan::dendaPerHari();
    }

    /**
     * Denda yang ditampilkan saat ini: denda final jika sudah selesai,
     * atau denda berjalan selama buku masih dianggap belum dikembalikan.
     */
    public function dendaSaatIni(): int
    {
        if ($this->status === 'dikembalikan') {
            return (int) $this->denda;
        }

        return max((int) $this->denda, $this->dendaBerjalan());
    }

    /**
     * Buku yang melewati jatuh tempo otomatis berstatus terlambat.
     */
    public static function perbaruiStatusTerlambat(): void
    {
        static::query()
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_jatuh_tempo', '<', today())
            ->update(['status' => 'terlambat']);
    }
}
