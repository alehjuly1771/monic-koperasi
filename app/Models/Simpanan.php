<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('simpanan')]
#[Fillable([
    'kode_transaksi', 'anggota_id', 'jenis', 'tipe', 'jumlah', 'saldo_setelah',
    'tanggal', 'keterangan', 'petugas_id',
])]
class Simpanan extends Model
{
    public const JENIS = [
        'pokok' => 'Simpanan Pokok',
        'wajib' => 'Simpanan Wajib',
        'sukarela' => 'Simpanan Sukarela',
    ];

    public const TIPE = [
        'setor' => 'Setoran',
        'tarik' => 'Penarikan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'saldo_setelah' => 'decimal:2',
            'tanggal' => 'date',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class)->withTrashed();
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function jenisLabel(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }

    public function tipeLabel(): string
    {
        return self::TIPE[$this->tipe] ?? $this->tipe;
    }
}
