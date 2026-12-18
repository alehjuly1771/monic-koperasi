<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanRequest;
use App\Services\AuditLogger;
use App\Services\LaporanService;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function __construct(private readonly LaporanService $laporan) {}

    public function index(LaporanRequest $request): View
    {
        $jenis = $request->jenis();
        $dari = $request->dari();
        $sampai = $request->sampai();

        return view('laporan.index', [
            'jenis' => $jenis,
            'dari' => $dari,
            'sampai' => $sampai,
            'laporan' => $this->laporan->susun($jenis, $dari, $sampai),
            'daftarJenis' => LaporanService::JENIS,
        ]);
    }

    /**
     * Ekspor CSV berpemisah titik koma (kompatibel dengan Excel berlokal
     * Indonesia) dengan BOM UTF-8.
     */
    public function export(LaporanRequest $request, AuditLogger $audit): StreamedResponse
    {
        $jenis = $request->jenis();
        $dari = $request->dari();
        $sampai = $request->sampai();
        $laporan = $this->laporan->susun($jenis, $dari, $sampai);

        $audit->catat('laporan.export', "Mengekspor laporan {$laporan['judul']} periode {$dari->toDateString()} s.d. {$sampai->toDateString()}");

        $namaFile = sprintf('laporan-%s-%s-%s.csv', $jenis, $dari->format('Ymd'), $sampai->format('Ymd'));

        return response()->streamDownload(function () use ($laporan, $dari, $sampai, $jenis) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [config('koperasi.nama')], ';');
            fputcsv($out, [$laporan['judul']], ';');
            if ($jenis !== 'anggota') {
                fputcsv($out, ['Periode', $dari->format('d/m/Y').' - '.$sampai->format('d/m/Y')], ';');
            }
            fputcsv($out, [], ';');

            fputcsv($out, array_column($laporan['kolom'], 'label'), ';');

            foreach ($laporan['baris'] as $baris) {
                $data = [];
                foreach ($laporan['kolom'] as $kunci => $kolom) {
                    $nilai = $baris[$kunci];
                    $data[] = match ($kolom['tipe']) {
                        'tanggal' => $nilai instanceof Carbon ? $nilai->format('d/m/Y') : $nilai,
                        'uang' => number_format((float) $nilai, 2, ',', ''),
                        default => $nilai,
                    };
                }
                fputcsv($out, $data, ';');
            }

            fputcsv($out, [], ';');
            foreach ($laporan['ringkasan'] as $label => $nilai) {
                fputcsv($out, [$label, is_float($nilai) ? number_format($nilai, 2, ',', '') : $nilai], ';');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
