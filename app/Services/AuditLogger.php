<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuditLogger
{
    /**
     * Atribut yang tidak boleh ikut tersimpan di audit log.
     */
    private const DISEMBUNYIKAN = ['password', 'remember_token'];

    public function __construct(private readonly Request $request) {}

    public function catat(
        string $aksi,
        string $deskripsi,
        ?Model $subjek = null,
        ?array $dataLama = null,
        ?array $dataBaru = null,
        ?int $userId = null,
    ): AuditLog {
        return AuditLog::create([
            'user_id' => $userId ?? $this->request->user()?->id,
            'aksi' => $aksi,
            'subjek_type' => $subjek?->getMorphClass(),
            'subjek_id' => $subjek?->getKey(),
            'deskripsi' => Str::limit($deskripsi, 250),
            'data_lama' => $this->bersihkan($dataLama),
            'data_baru' => $this->bersihkan($dataBaru),
            'ip_address' => $this->request->ip(),
            'user_agent' => Str::limit((string) $this->request->userAgent(), 250, ''),
            'created_at' => now(),
        ]);
    }

    /**
     * Catat perubahan model berdasarkan atribut yang berubah saja.
     */
    public function catatPerubahan(string $aksi, string $deskripsi, Model $subjek, array $original): ?AuditLog
    {
        $berubah = array_keys($subjek->getChanges());
        $berubah = array_diff($berubah, ['updated_at']);

        if ($berubah === []) {
            return null;
        }

        return $this->catat(
            $aksi,
            $deskripsi,
            $subjek,
            array_intersect_key($original, array_flip($berubah)),
            array_intersect_key($subjek->getAttributes(), array_flip($berubah)),
        );
    }

    private function bersihkan(?array $data): ?array
    {
        if ($data === null) {
            return null;
        }

        return array_diff_key($data, array_flip(self::DISEMBUNYIKAN));
    }
}
