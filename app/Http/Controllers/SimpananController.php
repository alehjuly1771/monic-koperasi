<?php

namespace App\Http\Controllers;

use App\Http\Requests\Simpanan\StoreSimpananRequest;
use App\Models\Anggota;
use App\Models\Simpanan;
use App\Services\SimpananService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SimpananController extends Controller
{
    /**
     * Staf melihat semua transaksi; anggota hanya melihat buku simpanannya.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Simpanan::class);

        $user = $request->user();

        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'jenis' => ['nullable', Rule::in(array_keys(Simpanan::JENIS))],
            'tipe' => ['nullable', Rule::in(array_keys(Simpanan::TIPE))],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $query = Simpanan::with(['anggota:id,no_anggota,nama', 'petugas:id,name'])
            ->when($filter['jenis'] ?? null, fn ($q, $v) => $q->where('jenis', $v))
            ->when($filter['tipe'] ?? null, fn ($q, $v) => $q->where('tipe', $v))
            ->when($filter['dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($filter['sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v));

        $anggota = null;

        if ($user->isStaff()) {
            $query->when($filter['q'] ?? null, fn ($q, $v) => $q->where(function ($sub) use ($v) {
                $sub->where('kode_transaksi', 'like', "%{$v}%")
                    ->orWhereHas('anggota', fn ($a) => $a->cari($v));
            }));
        } else {
            $anggota = $user->anggota;
            $query->where('anggota_id', $anggota?->id ?? 0);
        }

        return view('simpanan.index', [
            'simpanan' => $query->latest('tanggal')->latest('id')->paginate(15)->withQueryString(),
            'filter' => $filter,
            'anggota' => $anggota,
            'saldo' => $anggota?->ringkasanSaldo(),
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Simpanan::class);

        $terpilih = $request->integer('anggota')
            ? Anggota::aktif()->find($request->integer('anggota'))
            : null;

        return view('simpanan.create', compact('terpilih'));
    }

    public function store(StoreSimpananRequest $request, SimpananService $service): RedirectResponse
    {
        $data = $request->validated();
        $anggota = Anggota::findOrFail($data['anggota_id']);
        $metode = $data['tipe'] === 'setor' ? 'setor' : 'tarik';

        $simpanan = $service->{$metode}(
            $anggota,
            $data['jenis'],
            (float) $data['jumlah'],
            Carbon::parse($data['tanggal']),
            $data['keterangan'] ?? null,
            $request->user(),
        );

        return redirect()->route('simpanan.show', $simpanan)
            ->with('success', "Transaksi {$simpanan->kode_transaksi} berhasil dicatat.");
    }

    /**
     * Bukti transaksi yang dapat dicetak.
     */
    public function show(Simpanan $simpanan): View
    {
        Gate::authorize('view', $simpanan);

        $simpanan->load(['anggota', 'petugas:id,name']);

        return view('simpanan.show', compact('simpanan'));
    }
}
