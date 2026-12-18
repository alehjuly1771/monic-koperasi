<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pinjaman\KeputusanPinjamanRequest;
use App\Http\Requests\Pinjaman\PencairanPinjamanRequest;
use App\Http\Requests\Pinjaman\SimulasiPinjamanRequest;
use App\Http\Requests\Pinjaman\StorePinjamanRequest;
use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Services\KalkulatorPinjaman;
use App\Services\PinjamanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PinjamanController extends Controller
{
    public function __construct(private readonly PinjamanService $pinjamanService) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Pinjaman::class);

        $user = $request->user();

        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Pinjaman::STATUSES))],
        ]);

        $pinjaman = Pinjaman::with('anggota:id,no_anggota,nama')
            ->when(! $user->isStaff(), fn ($q) => $q->where('anggota_id', $user->anggota?->id ?? 0))
            ->when($filter['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($user->isStaff() && ($filter['q'] ?? null), fn ($q) => $q->where(function ($sub) use ($filter) {
                $sub->where('kode_pinjaman', 'like', "%{$filter['q']}%")
                    ->orWhereHas('anggota', fn ($a) => $a->cari($filter['q']));
            }))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('pinjaman.index', compact('pinjaman', 'filter'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Pinjaman::class);

        $user = $request->user();
        $terpilih = $user->isStaff()
            ? ($request->integer('anggota') ? Anggota::aktif()->find($request->integer('anggota')) : null)
            : $user->anggota;

        return view('pinjaman.create', [
            'terpilih' => $terpilih,
            'pinjamanAktif' => $user->isAnggota() ? $terpilih?->pinjamanAktif() : null,
        ]);
    }

    public function store(StorePinjamanRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $anggota = $user->isStaff()
            ? Anggota::findOrFail($data['anggota_id'])
            : $user->anggota;

        $pinjaman = $this->pinjamanService->ajukan(
            $anggota,
            (float) $data['jumlah_pinjaman'],
            (int) $data['tenor_bulan'],
            $data['tujuan'],
            $user,
        );

        return redirect()->route('pinjaman.show', $pinjaman)
            ->with('success', "Pengajuan pinjaman {$pinjaman->kode_pinjaman} berhasil dikirim.");
    }

    public function show(Pinjaman $pinjaman, KalkulatorPinjaman $kalkulator): View
    {
        Gate::authorize('view', $pinjaman);

        $pinjaman->load(['anggota', 'pengaju:id,name', 'pemutus:id,name', 'pencair:id,name', 'angsuran.petugas:id,name']);

        $angsuranBerikutnya = $pinjaman->angsuran->firstWhere('status', 'belum_bayar');
        $pembayaranTerakhir = $pinjaman->angsuran->where('status', 'lunas')->max('tanggal_bayar');

        return view('pinjaman.show', [
            'pinjaman' => $pinjaman,
            'angsuranBerikutnya' => $angsuranBerikutnya,
            'tanggalBayarMin' => $pembayaranTerakhir ?? $pinjaman->tanggal_pencairan,
            'estimasiDenda' => $angsuranBerikutnya?->hitungDenda(today()) ?? 0,
            // Sebelum dicairkan, tampilkan proyeksi jadwal tanpa tanggal.
            'proyeksi' => $pinjaman->angsuran->isEmpty()
                ? $kalkulator->jadwal((float) $pinjaman->jumlah_pinjaman, $pinjaman->tenor_bulan, (float) $pinjaman->bunga_persen)
                : [],
        ]);
    }

    /**
     * Simulasi angsuran untuk form pengajuan (dipanggil via Fetch API).
     */
    public function simulasi(SimulasiPinjamanRequest $request, KalkulatorPinjaman $kalkulator): JsonResponse
    {
        $jumlah = (float) $request->validated('jumlah_pinjaman');
        $tenor = (int) $request->validated('tenor_bulan');
        $bunga = (float) config('koperasi.bunga_pinjaman');

        return response()->json([
            'ringkasan' => $kalkulator->ringkasan($jumlah, $tenor, $bunga),
            'jadwal' => $kalkulator->jadwal($jumlah, $tenor, $bunga),
        ]);
    }

    public function putuskan(KeputusanPinjamanRequest $request, Pinjaman $pinjaman): RedirectResponse
    {
        $disetujui = $request->validated('keputusan') === 'setujui';

        $this->pinjamanService->putuskan($pinjaman, $disetujui, $request->validated('catatan'), $request->user());

        return redirect()->route('pinjaman.show', $pinjaman)
            ->with('success', $disetujui ? 'Pinjaman disetujui dan siap dicairkan.' : 'Pengajuan pinjaman ditolak.');
    }

    public function cairkan(PencairanPinjamanRequest $request, Pinjaman $pinjaman): RedirectResponse
    {
        $this->pinjamanService->cairkan($pinjaman, Carbon::parse($request->validated('tanggal_pencairan')), $request->user());

        return redirect()->route('pinjaman.show', $pinjaman)
            ->with('success', 'Dana pinjaman dicairkan dan jadwal angsuran telah dibuat.');
    }
}
