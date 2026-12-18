<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

#[Table('audit_logs', timestamps: false)]
#[Fillable([
    'user_id', 'aksi', 'subjek_type', 'subjek_id', 'deskripsi',
    'data_lama', 'data_baru', 'ip_address', 'user_agent', 'created_at',
])]
class AuditLog extends Model
{
    /**
     * Label aksi untuk tampilan, dikelompokkan per modul (prefiks kode aksi).
     */
    public const AKSI = [
        'Akun' => [
            'auth.login' => 'Masuk',
            'auth.logout' => 'Keluar',
            'auth.reset_password' => 'Atur ulang kata sandi',
            'profil.ubah' => 'Ubah profil',
            'profil.password' => 'Ganti kata sandi',
        ],
        'Anggota' => [
            'anggota.registrasi' => 'Pendaftaran mandiri',
            'anggota.tambah' => 'Tambah anggota',
            'anggota.verifikasi' => 'Verifikasi anggota',
            'anggota.tolak' => 'Tolak pendaftaran',
            'anggota.ubah' => 'Ubah data anggota',
            'anggota.status' => 'Ubah status anggota',
            'anggota.hapus' => 'Hapus anggota',
        ],
        'Simpanan' => [
            'simpanan.setor' => 'Setoran simpanan',
            'simpanan.tarik' => 'Penarikan simpanan',
        ],
        'Pinjaman' => [
            'pinjaman.ajukan' => 'Pengajuan pinjaman',
            'pinjaman.setujui' => 'Persetujuan pinjaman',
            'pinjaman.tolak' => 'Penolakan pinjaman',
            'pinjaman.cairkan' => 'Pencairan pinjaman',
            'angsuran.bayar' => 'Pembayaran angsuran',
        ],
        'Administrasi' => [
            'pengguna.tambah' => 'Tambah akun staf',
            'pengguna.ubah' => 'Ubah akun staf',
            'pengguna.status' => 'Ubah status akun staf',
            'laporan.export' => 'Ekspor laporan',
        ],
    ];

    private const ATRIBUT = [
        'kode_transaksi' => 'Kode transaksi',
        'kode_pinjaman' => 'Kode pinjaman',
        'anggota_id' => 'ID anggota',
        'no_anggota' => 'No. anggota',
        'user_id' => 'ID akun',
        'nik' => 'NIK',
        'nama' => 'Nama',
        'name' => 'Nama',
        'email' => 'Email',
        'role' => 'Peran',
        'is_active' => 'Akun aktif',
        'jenis_kelamin' => 'Jenis kelamin',
        'tempat_lahir' => 'Tempat lahir',
        'tanggal_lahir' => 'Tanggal lahir',
        'alamat' => 'Alamat',
        'no_hp' => 'No. HP',
        'pekerjaan' => 'Pekerjaan',
        'status' => 'Status',
        'jenis' => 'Jenis simpanan',
        'tipe' => 'Transaksi',
        'jumlah' => 'Jumlah',
        'saldo_setelah' => 'Saldo setelah transaksi',
        'tanggal' => 'Tanggal',
        'jumlah_pinjaman' => 'Jumlah pinjaman',
        'tenor_bulan' => 'Tenor (bulan)',
        'bunga_persen' => 'Bunga (%/bulan)',
        'total_bunga' => 'Total bunga',
        'total_kewajiban' => 'Total kewajiban',
        'angsuran_per_bulan' => 'Angsuran per bulan',
        'catatan' => 'Catatan',
        'tanggal_pencairan' => 'Tanggal pencairan',
        'angsuran_ke' => 'Angsuran ke',
        'denda' => 'Denda',
        'total_bayar' => 'Total dibayar',
        'tanggal_bayar' => 'Tanggal bayar',
        'created_at' => 'Dibuat',
        'updated_at' => 'Diperbarui',
    ];

    private const ATRIBUT_UANG = [
        'jumlah', 'saldo_setelah', 'jumlah_pinjaman', 'total_bunga', 'total_kewajiban',
        'angsuran_per_bulan', 'sisa_kewajiban', 'denda', 'total_bayar',
    ];

    private const ATRIBUT_TANGGAL = [
        'tanggal', 'tanggal_lahir', 'tanggal_bergabung', 'tanggal_pengajuan',
        'tanggal_pencairan', 'tanggal_bayar', 'tanggal_lunas', 'jatuh_tempo',
    ];

    protected function casts(): array
    {
        return [
            'data_lama' => 'array',
            'data_baru' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subjek(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return array<string, string> kode aksi => label, tanpa pengelompokan
     */
    public static function daftarAksi(): array
    {
        return array_merge(...array_values(self::AKSI));
    }

    public function aksiLabel(): string
    {
        return self::daftarAksi()[$this->aksi] ?? $this->aksi;
    }

    public function modul(): string
    {
        foreach (self::AKSI as $modul => $aksi) {
            if (isset($aksi[$this->aksi])) {
                return $modul;
            }
        }

        return 'Lainnya';
    }

    /**
     * Tautan ke data yang dicatat, bila masih ada dan memiliki halaman.
     */
    public function subjekUrl(): ?string
    {
        if (! $this->subjek_id) {
            return null;
        }

        return match ($this->subjek_type) {
            // Anggota yang sudah dihapus (soft delete) tidak punya halaman lagi.
            'anggota' => Anggota::whereKey($this->subjek_id)->exists() ? route('anggota.show', $this->subjek_id) : null,
            'simpanan' => route('simpanan.show', $this->subjek_id),
            'pinjaman' => route('pinjaman.show', $this->subjek_id),
            'angsuran' => route('angsuran.show', $this->subjek_id),
            'user' => User::whereKey($this->subjek_id)->whereIn('role', [User::ROLE_ADMIN, User::ROLE_PETUGAS])->exists()
                ? route('pengguna.edit', $this->subjek_id) : null,
            default => null,
        };
    }

    public function subjekLabel(): string
    {
        $jenis = [
            'anggota' => 'Anggota',
            'simpanan' => 'Transaksi simpanan',
            'pinjaman' => 'Pinjaman',
            'angsuran' => 'Angsuran',
            'user' => 'Akun pengguna',
        ][$this->subjek_type] ?? ucfirst((string) $this->subjek_type);

        return "{$jenis} #{$this->subjek_id}";
    }

    public static function labelAtribut(string $kunci): string
    {
        return self::ATRIBUT[$kunci] ?? ucfirst(str_replace('_', ' ', $kunci));
    }

    /**
     * Urutkan atribut mengikuti urutan daftar label (kode dan identitas dulu).
     *
     * @param  list<string>  $kunci
     * @return list<string>
     */
    public static function urutkanAtribut(array $kunci): array
    {
        $posisi = array_flip(array_keys(self::ATRIBUT));
        usort($kunci, fn ($a, $b) => ($posisi[$a] ?? PHP_INT_MAX) <=> ($posisi[$b] ?? PHP_INT_MAX));

        return $kunci;
    }

    /**
     * Format nilai data lama/baru agar mudah dibaca: label status/jenis,
     * rupiah, tanggal, dan ya/tidak.
     */
    public function formatNilai(string $kunci, mixed $nilai): string
    {
        if ($nilai === null || $nilai === '') {
            return '-';
        }

        if (is_bool($nilai) || ($kunci === 'is_active' && in_array($nilai, [0, 1, '0', '1'], true))) {
            return $nilai ? 'Ya' : 'Tidak';
        }

        if (is_array($nilai)) {
            return json_encode($nilai, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        $label = match ($kunci) {
            'status' => match ($this->subjek_type) {
                'anggota' => Anggota::STATUSES,
                'pinjaman' => Pinjaman::STATUSES,
                'angsuran' => ['belum_bayar' => 'Belum bayar', 'lunas' => 'Lunas'],
                default => [],
            },
            'jenis' => Simpanan::JENIS,
            'tipe' => Simpanan::TIPE,
            'role' => User::ROLES,
            'jenis_kelamin' => ['L' => 'Laki-laki', 'P' => 'Perempuan'],
            default => [],
        };

        if (isset($label[$nilai])) {
            return $label[$nilai];
        }

        if (in_array($kunci, self::ATRIBUT_UANG, true) && is_numeric($nilai)) {
            return 'Rp '.number_format((float) $nilai, 0, ',', '.');
        }

        if (is_string($nilai) && preg_match('/^\d{4}-\d{2}-\d{2}/', $nilai)) {
            $waktu = Carbon::parse($nilai)->timezone(config('app.timezone'));

            // Kolom bertipe tanggal (tanpa jam) disimpan sebagai tengah malam.
            return in_array($kunci, self::ATRIBUT_TANGGAL, true) || strlen($nilai) === 10
                ? $waktu->translatedFormat('d F Y')
                : $waktu->translatedFormat('d F Y, H:i');
        }

        return (string) $nilai;
    }
}
