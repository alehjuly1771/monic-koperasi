<?php

namespace App\Models;

use Database\Factories\AnggotaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('anggota')]
#[Fillable([
    'user_id', 'nik', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
    'alamat', 'no_hp', 'pekerjaan',
])]
class Anggota extends Model
{
    /** @use HasFactory<AnggotaFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_NONAKTIF = 'nonaktif';

    public const STATUS_DITOLAK = 'ditolak';

    public const STATUSES = [
        self::STATUS_PENDING => 'Menunggu Verifikasi',
        self::STATUS_AKTIF => 'Aktif',
        self::STATUS_NONAKTIF => 'Nonaktif',
        self::STATUS_DITOLAK => 'Ditolak',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_bergabung' => 'date',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function simpanan(): HasMany
    {
        return $this->hasMany(Simpanan::class);
    }

    public function pinjaman(): HasMany
    {
        return $this->hasMany(Pinjaman::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    public function scopeCari(Builder $query, ?string $keyword): Builder
    {
        if (blank($keyword)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('nama', 'like', "%{$keyword}%")
                ->orWhere('no_anggota', 'like', "%{$keyword}%")
                ->orWhere('nik', 'like', "%{$keyword}%");
        });
    }

    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * Saldo satu jenis simpanan, dihitung dari seluruh transaksinya.
     */
    public function saldoSimpanan(string $jenis): float
    {
        return (float) $this->simpanan()
            ->where('jenis', $jenis)
            ->selectRaw("COALESCE(SUM(CASE WHEN tipe = 'setor' THEN jumlah ELSE -jumlah END), 0) AS saldo")
            ->value('saldo');
    }

    /**
     * Saldo seluruh jenis simpanan dalam satu query.
     *
     * @return array{pokok: float, wajib: float, sukarela: float, total: float}
     */
    public function ringkasanSaldo(): array
    {
        $rows = $this->simpanan()
            ->selectRaw("jenis, SUM(CASE WHEN tipe = 'setor' THEN jumlah ELSE -jumlah END) AS saldo")
            ->groupBy('jenis')
            ->pluck('saldo', 'jenis');

        $saldo = [];
        foreach (array_keys(Simpanan::JENIS) as $jenis) {
            $saldo[$jenis] = (float) ($rows[$jenis] ?? 0);
        }
        $saldo['total'] = array_sum($saldo);

        return $saldo;
    }

    public function pinjamanAktif(): ?Pinjaman
    {
        return $this->pinjaman()
            ->whereIn('status', Pinjaman::STATUS_BERJALAN)
            ->latest('id')
            ->first();
    }
}
