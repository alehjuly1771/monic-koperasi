<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pengguna\PenggunaRequest;
use App\Models\Anggota;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Pengelolaan akun staf (admin dan petugas) oleh admin.
 */
class PenggunaController extends Controller
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function index(Request $request): View
    {
        Gate::authorize('kelola-pengguna');

        // Akun staf (dikelola di sini) dipisah dari akun anggota (status
        // akunnya mengikuti status keanggotaan di modul anggota).
        $filter = $request->validate([
            'tab' => ['nullable', Rule::in(['staf', 'anggota'])],
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in([User::ROLE_ADMIN, User::ROLE_PETUGAS])],
        ]);
        $tab = $filter['tab'] ?? 'staf';

        $pengguna = User::query()
            ->when($tab === 'staf', fn ($q) => $q
                ->whereIn('role', [User::ROLE_ADMIN, User::ROLE_PETUGAS])
                ->when($filter['role'] ?? null, fn ($q, $v) => $q->where('role', $v))
                ->orderByRaw("FIELD(role, 'admin', 'petugas')")
                ->orderBy('name'))
            ->when($tab === 'anggota', fn ($q) => $q
                ->where('role', User::ROLE_ANGGOTA)
                ->with('anggota:id,user_id,no_anggota,status')
                // Urut no. anggota menurun; akun yang belum bernomor paling atas.
                ->orderByRaw('(SELECT no_anggota FROM anggota WHERE anggota.user_id = users.id) IS NULL DESC')
                ->orderByDesc(Anggota::select('no_anggota')->whereColumn('anggota.user_id', 'users.id'))
                ->orderByDesc('users.id'))
            ->when($filter['q'] ?? null, fn ($q, $v) => $q->where(fn ($s) => $s->where('name', 'like', "%{$v}%")->orWhere('email', 'like', "%{$v}%")))
            ->paginate(15)
            ->withQueryString();

        $jumlah = User::selectRaw("SUM(role IN ('admin', 'petugas')) AS staf, SUM(role = 'anggota') AS anggota")->first();

        return view('admin.pengguna.index', compact('pengguna', 'filter', 'tab', 'jumlah'));
    }

    public function create(): View
    {
        Gate::authorize('kelola-pengguna');

        return view('admin.pengguna.form', ['pengguna' => new User(['role' => User::ROLE_PETUGAS])]);
    }

    public function store(PenggunaRequest $request): RedirectResponse
    {
        $pengguna = User::create([...$request->validated(), 'is_active' => true]);

        $this->audit->catat('pengguna.tambah', "Menambahkan akun {$pengguna->roleLabel()} {$pengguna->name}", $pengguna, null, $pengguna->only(['name', 'email', 'role']));

        return redirect()->route('pengguna.index')->with('success', "Akun {$pengguna->name} berhasil dibuat.");
    }

    public function edit(User $pengguna): View
    {
        Gate::authorize('kelola-pengguna');
        $this->pastikanStaf($pengguna);

        return view('admin.pengguna.form', compact('pengguna'));
    }

    public function update(PenggunaRequest $request, User $pengguna): RedirectResponse
    {
        $this->pastikanStaf($pengguna);

        $data = $request->validated();
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        if ($pengguna->is($request->user()) && $data['role'] !== User::ROLE_ADMIN) {
            throw ValidationException::withMessages(['role' => 'Anda tidak dapat menurunkan peran akun Anda sendiri.']);
        }

        $original = $pengguna->getOriginal();
        $pengguna->update($data);
        $this->audit->catatPerubahan('pengguna.ubah', "Mengubah akun {$pengguna->name}", $pengguna, $original);

        return redirect()->route('pengguna.index')->with('success', "Akun {$pengguna->name} berhasil diperbarui.");
    }

    /**
     * Aktifkan/nonaktifkan akun. Akun anggota mengikuti status keanggotaan
     * sehingga diatur dari modul anggota.
     */
    public function ubahStatus(Request $request, User $pengguna): RedirectResponse
    {
        Gate::authorize('kelola-pengguna');
        $this->pastikanStaf($pengguna);

        if ($pengguna->is($request->user())) {
            return back()->withErrors(['pengguna' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $pengguna->update(['is_active' => ! $pengguna->is_active]);

        $this->audit->catat(
            'pengguna.status',
            ($pengguna->is_active ? 'Mengaktifkan' : 'Menonaktifkan')." akun {$pengguna->name}",
            $pengguna,
            ['is_active' => ! $pengguna->is_active],
            ['is_active' => $pengguna->is_active],
        );

        return back()->with('success', "Akun {$pengguna->name} ".($pengguna->is_active ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    private function pastikanStaf(User $pengguna): void
    {
        abort_unless($pengguna->isStaff(), 404);
    }
}
