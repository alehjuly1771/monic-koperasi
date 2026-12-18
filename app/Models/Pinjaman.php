<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('pinjaman')]
#[Fillable([
    'kode_pinjaman', 'anggota_id', 'jumlah_pinjaman', 'tenor_bulan', 'bunga_persen',
    'total_bunga', 'total_kewajiban', 'angsuran_per_bulan', 'sisa_kewajiban', 'tujuan',
    'status', 'tanggal_pengajuan', 'diajukan_oleh',
])]
class Pinjaman extends Model
{
    public const STATUS_DIAJUKAN = 'diajukan';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    public const STATUS_DICAIRKAN = 'dicairkan';

    public const STATUS_LUNAS = 'lunas';

    public const STATUSES = [
        self::STATUS_DIAJUKAN => 'Diajukan',
        self::STATUS_DISETUJUI => 'Disetujui',
        self::STATUS_DITOLAK => 'Ditolak',
        self::STATUS_DICAIRKAN => 'Berjalan',
        self::STATUS_LUNAS => 'Lunas',
    ];

    /**
     * Status yang menandakan anggota masih memiliki pinjaman yang belum selesai.
     */
    public const STATUS_BERJALAN = [
        self::STATUS_DIAJUKAN,
        self::STATUS_DISETUJUI,
        self::STATUS_DICAIRKAN,
    ];

    protected function casts(): array
    {
        return [
            'jumlah_pinjaman' => 'decimal:2',
            'bunga_persen' => 'decimal:2',
            'total_bunga' => 'decimal:2',
            'total_kewajiban' => 'decimal:2',
            'angsuran_per_bulan' => 'decimal:2',
            'sisa_kewajiban' => 'decimal:2',
            'tanggal_pengajuan' => 'date',
            'diputuskan_pada' => 'datetime',
            'tanggal_pencairan' => 'date',
            'tanggal_lunas' => 'date',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class)->withTrashed();
    }

    public function angsuran(): HasMany
    {
        return $this->hasMany(Angsuran::class)->orderBy('angsuran_ke');
    }

    public function pengaju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diajukan_oleh');
    }

    public function pemutus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diputuskan_oleh');
    }

    public function pencair(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicairkan_oleh');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isStatus(string ...$statuses): bool
    {
        return in_array($this->status, $statuses, true);
    }

    public function angsuranBerikutnya(): ?Angsuran
    {
        return $this->angsuran()->where('status', Angsuran::STATUS_BELUM_BAYAR)->first();
    }
}
