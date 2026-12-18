<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Table('angsuran')]
#[Fillable(['pinjaman_id', 'angsuran_ke', 'jatuh_tempo', 'pokok', 'bunga', 'jumlah'])]
class Angsuran extends Model
{
    public const STATUS_BELUM_BAYAR = 'belum_bayar';

    public const STATUS_LUNAS = 'lunas';

    protected function casts(): array
    {
        return [
            'jatuh_tempo' => 'date',
            'tanggal_bayar' => 'date',
            'pokok' => 'decimal:2',
            'bunga' => 'decimal:2',
            'jumlah' => 'decimal:2',
            'denda' => 'decimal:2',
            'total_bayar' => 'decimal:2',
        ];
    }

    public function pinjaman(): BelongsTo
    {
        return $this->belongsTo(Pinjaman::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function scopeBelumBayar(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_BELUM_BAYAR);
    }

    public function isLunas(): bool
    {
        return $this->status === self::STATUS_LUNAS;
    }

    public function isTerlambat(?Carbon $pada = null): bool
    {
        return ! $this->isLunas() && $this->jatuh_tempo->lt(($pada ?? today())->startOfDay());
    }

    /**
     * Denda keterlambatan: persentase per hari dari nilai angsuran.
     */
    public function hitungDenda(Carbon $tanggalBayar): float
    {
        $hariTerlambat = (int) $this->jatuh_tempo->diffInDays($tanggalBayar->copy()->startOfDay(), false);

        if ($hariTerlambat <= 0) {
            return 0.0;
        }

        $persen = (float) config('koperasi.denda_per_hari');

        return round((float) $this->jumlah * $persen / 100 * $hariTerlambat);
    }
}
