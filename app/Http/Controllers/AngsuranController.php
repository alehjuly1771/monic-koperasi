<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pinjaman\BayarAngsuranRequest;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Services\AngsuranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AngsuranController extends Controller
{
    /**
     * Tab "tagihan" menampilkan angsuran belum dibayar dari pinjaman berjalan;
     * tab "riwayat" menampilkan pembayaran yang sudah diterima.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Angsuran::class);

        $filter = $request->validate([
            'tab' => ['nullable', Rule::in(['tagihan', 'riwayat'])],
            'q' => ['nullable', 'string', 'max:100'],
            'terlambat' => ['nullable', 'boolean'],
        ]);
        $tab = $filter['tab'] ?? 'tagihan';

        $query = Angsuran::with(['pinjaman:id,kode_pinjaman,anggota_id', 'pinjaman.anggota:id,no_anggota,nama', 'petugas:id,name'])
            ->when($filter['q'] ?? null, fn ($q, $v) => $q->whereHas('pinjaman', function ($p) use ($v) {
                $p->where('kode_pinjaman', 'like', "%{$v}%")->orWhereHas('anggota', fn ($a) => $a->cari($v));
            }));

        if ($tab === 'tagihan') {
            $query->belumBayar()
                ->whereHas('pinjaman', fn ($q) => $q->where('status', Pinjaman::STATUS_DICAIRKAN))
                // Hanya angsuran tertua per pinjaman yang dapat dibayar saat ini.
                ->whereRaw('angsuran_ke = (SELECT MIN(a2.angsuran_ke) FROM angsuran a2 WHERE a2.pinjaman_id = angsuran.pinjaman_id AND a2.status = ?)', [Angsuran::STATUS_BELUM_BAYAR])
                ->when($filter['terlambat'] ?? false, fn ($q) => $q->where('jatuh_tempo', '<', today()->toDateString()))
                ->orderBy('jatuh_tempo');
        } else {
            $query->where('status', Angsuran::STATUS_LUNAS)->latest('tanggal_bayar')->latest('id');
        }

        return view('angsuran.index', [
            'angsuran' => $query->paginate(15)->withQueryString(),
            'filter' => $filter,
            'tab' => $tab,
        ]);
    }

    public function store(BayarAngsuranRequest $request, Pinjaman $pinjaman, AngsuranService $service): RedirectResponse
    {
        $angsuran = $service->bayar(
            $pinjaman,
            Carbon::parse($request->validated('tanggal_bayar')),
            $request->validated('keterangan'),
            $request->user(),
        );

        return redirect()->route('angsuran.show', $angsuran)
            ->with('success', "Pembayaran angsuran ke-{$angsuran->angsuran_ke} berhasil dicatat.");
    }

    /**
     * Bukti pembayaran angsuran yang dapat dicetak.
     */
    public function show(Angsuran $angsuran): View
    {
        Gate::authorize('view', $angsuran);

        abort_unless($angsuran->isLunas(), 404);

        $angsuran->load(['pinjaman.anggota', 'petugas:id,name']);

        return view('angsuran.show', compact('angsuran'));
    }
}
