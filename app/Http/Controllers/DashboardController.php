<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isStaff()) {
            return view($user->isAdmin() ? 'admin.dashboard' : 'petugas.dashboard', [
                'statistik' => $this->dashboard->statistikStaf(),
                'pendaftarBaru' => Anggota::where('status', Anggota::STATUS_PENDING)->latest()->limit(5)->get(),
                'pengajuanBaru' => Pinjaman::with('anggota:id,nama,no_anggota')
                    ->whereIn('status', [Pinjaman::STATUS_DIAJUKAN, Pinjaman::STATUS_DISETUJUI])
                    ->oldest()->limit(5)->get(),
                'jatuhTempo' => Angsuran::with('pinjaman:id,kode_pinjaman,anggota_id', 'pinjaman.anggota:id,nama')
                    ->belumBayar()
                    ->whereHas('pinjaman', fn ($q) => $q->where('status', Pinjaman::STATUS_DICAIRKAN))
                    ->where('jatuh_tempo', '<=', today()->addDays(7)->toDateString())
                    ->orderBy('jatuh_tempo')->limit(8)->get(),
            ]);
        }

        $anggota = $user->anggota;

        return view('anggota.dashboard', [
            'anggota' => $anggota,
            'saldo' => $anggota?->ringkasanSaldo(),
            'pinjamanAktif' => $anggota?->pinjamanAktif(),
            'transaksiTerakhir' => $anggota?->simpanan()->latest('tanggal')->latest('id')->limit(5)->get() ?? collect(),
        ]);
    }

    public function grafik(): JsonResponse
    {
        Gate::authorize('staff');

        return response()->json($this->dashboard->grafikBulanan());
    }
}
