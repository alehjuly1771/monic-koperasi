<?php

namespace App\Http\Controllers;

use App\Http\Requests\Anggota\StoreAnggotaRequest;
use App\Http\Requests\Anggota\UbahStatusAnggotaRequest;
use App\Http\Requests\Anggota\UpdateAnggotaRequest;
use App\Http\Requests\Anggota\VerifikasiAnggotaRequest;
use App\Models\Anggota;
use App\Services\AnggotaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    public function __construct(private readonly AnggotaService $anggotaService) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Anggota::class);

        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Anggota::STATUSES))],
        ]);

        $anggota = Anggota::query()
            ->cari($filter['q'] ?? null)
            ->when($filter['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            // Urut no. anggota menurun (terbaru di atas). Yang belum bernomor
            // (pendaftar baru/ditolak) paling atas, diurut dari pendaftaran terbaru.
            ->orderByRaw('no_anggota IS NULL DESC')
            ->orderByDesc('no_anggota')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('anggota.index', compact('anggota', 'filter'));
    }

    public function create(): View
    {
        Gate::authorize('create', Anggota::class);

        return view('anggota.create', ['anggota' => new Anggota]);
    }

    public function store(StoreAnggotaRequest $request): RedirectResponse
    {
        $anggota = $this->anggotaService->tambahOlehStaf(
            $request->dataAnggota(),
            $request->dataAkun(),
            $request->user(),
            $request->boolean('catat_simpanan_pokok'),
        );

        return redirect()->route('anggota.show', $anggota)
            ->with('success', "Anggota {$anggota->nama} berhasil ditambahkan dengan nomor {$anggota->no_anggota}.");
    }

    public function show(Anggota $anggota): View
    {
        Gate::authorize('view', $anggota);

        $anggota->load(['user', 'verifikator']);

        return view('anggota.show', [
            'anggota' => $anggota,
            'saldo' => $anggota->ringkasanSaldo(),
            'simpanan' => $anggota->simpanan()->with('petugas:id,name')->latest('tanggal')->latest('id')->paginate(10, ['*'], 'hal_simpanan'),
            'pinjaman' => $anggota->pinjaman()->latest('id')->get(),
        ]);
    }

    public function edit(Anggota $anggota): View
    {
        Gate::authorize('update', $anggota);

        return view('anggota.edit', compact('anggota'));
    }

    public function update(UpdateAnggotaRequest $request, Anggota $anggota): RedirectResponse
    {
        $this->anggotaService->perbarui($anggota, $request->dataAnggota());

        return redirect()->route('anggota.show', $anggota)->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota): RedirectResponse
    {
        Gate::authorize('delete', $anggota);

        $this->anggotaService->hapus($anggota);

        return redirect()->route('anggota.index')->with('success', "Anggota {$anggota->nama} telah dihapus.");
    }

    public function verifikasi(VerifikasiAnggotaRequest $request, Anggota $anggota): RedirectResponse
    {
        $disetujui = $request->validated('keputusan') === 'setujui';

        $anggota = $this->anggotaService->verifikasi(
            $anggota,
            $disetujui,
            $request->user(),
            $disetujui && $request->boolean('catat_simpanan_pokok'),
        );

        return redirect()->route('anggota.show', $anggota)->with(
            'success',
            $disetujui
                ? "Anggota diverifikasi dengan nomor {$anggota->no_anggota}."
                : 'Pendaftaran anggota ditolak.'
        );
    }

    public function ubahStatus(UbahStatusAnggotaRequest $request, Anggota $anggota): RedirectResponse
    {
        $this->anggotaService->ubahStatus($anggota, $request->validated('status'));

        return back()->with('success', "Status anggota diubah menjadi {$anggota->statusLabel()}.");
    }

    /**
     * Pencarian anggota aktif untuk input transaksi (dipanggil via Fetch API).
     */
    public function cari(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Anggota::class);

        $q = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? null;

        $hasil = Anggota::aktif()
            ->cari($q)
            ->orderByDesc('no_anggota')
            ->limit(10)
            ->get(['id', 'no_anggota', 'nama', 'nik'])
            ->map(fn (Anggota $a) => [
                'id' => $a->id,
                'no_anggota' => $a->no_anggota,
                'nama' => $a->nama,
                'nik' => substr($a->nik, 0, 4).str_repeat('*', 8).substr($a->nik, -4),
            ]);

        return response()->json(['data' => $hasil]);
    }

    /**
     * Ringkasan saldo dan pinjaman anggota (dipanggil via Fetch API).
     */
    public function ringkasan(Anggota $anggota): JsonResponse
    {
        Gate::authorize('view', $anggota);

        $pinjaman = $anggota->pinjamanAktif();

        return response()->json([
            'id' => $anggota->id,
            'no_anggota' => $anggota->no_anggota,
            'nama' => $anggota->nama,
            'status' => $anggota->status,
            'saldo' => $anggota->ringkasanSaldo(),
            'pinjaman_aktif' => $pinjaman ? [
                'kode' => $pinjaman->kode_pinjaman,
                'status' => $pinjaman->statusLabel(),
                'sisa_kewajiban' => (float) $pinjaman->sisa_kewajiban,
            ] : null,
        ]);
    }
}
