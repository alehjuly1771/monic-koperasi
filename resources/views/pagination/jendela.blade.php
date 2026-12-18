{{--
    Paginasi ringkas: hanya 3 nomor halaman yang tampil dan "bergeser"
    mengikuti halaman aktif (mis. 4 5 6 saat berada di halaman 5).
--}}
@if ($paginator->hasPages())
    @php
        $aktif = $paginator->currentPage();
        $terakhir = $paginator->lastPage();
        $lebar = 3;
        $awal = max(1, min($aktif - 1, $terakhir - $lebar + 1));
        $akhir = min($terakhir, $awal + $lebar - 1);
    @endphp

    <nav class="d-flex flex-wrap align-items-center justify-content-between gap-2 d-print-none" aria-label="Navigasi halaman">
        <p class="small text-muted mb-0">
            {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>

        <ul class="pagination">
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" aria-label="Halaman sebelumnya"><i class="bi bi-chevron-left" aria-hidden="true"></i></span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"><i class="bi bi-chevron-left" aria-hidden="true"></i></a>
                </li>
            @endif

            @foreach (range($awal, $akhir) as $halaman)
                @if ($halaman === $aktif)
                    <li class="page-item active" aria-current="page"><span class="page-link">{{ $halaman }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $paginator->url($halaman) }}" aria-label="Halaman {{ $halaman }}">{{ $halaman }}</a></li>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" aria-label="Halaman berikutnya"><i class="bi bi-chevron-right" aria-hidden="true"></i></span>
                </li>
            @endif
        </ul>
    </nav>
@endif
