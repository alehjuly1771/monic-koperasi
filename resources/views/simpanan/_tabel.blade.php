{{-- Tabel mutasi simpanan. $tampilkanAnggota: tampilkan kolom anggota (untuk staf). --}}
<div class="table-responsive">
    <table class="table table-hover">
        <caption class="visually-hidden">Mutasi simpanan</caption>
        <thead>
            <tr>
                <th scope="col">Tanggal</th>
                @if ($tampilkanAnggota)<th scope="col">Anggota</th>@endif
                <th scope="col">Transaksi</th>
                <th scope="col" class="text-end">Jumlah</th>
                <th scope="col" class="text-end">Saldo</th>
                <th scope="col" class="d-print-none"><span class="visually-hidden">Bukti</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($simpanan as $s)
                <tr>
                    <td class="text-nowrap">
                        {{ $s->tanggal->translatedFormat('d M Y') }}
                        <span class="cell-sub">{{ $s->kode_transaksi }}</span>
                    </td>
                    @if ($tampilkanAnggota)
                        <td>
                            <a href="{{ route('anggota.show', $s->anggota_id) }}" class="link-quiet">{{ $s->anggota->nama }}</a>
                            <span class="cell-sub">{{ $s->anggota->no_anggota }}</span>
                        </td>
                    @endif
                    <td>
                        {{ $s->jenisLabel() }}
                        <span class="cell-sub">{{ $s->tipeLabel() }}{{ $s->keterangan ? ', '.$s->keterangan : '' }}</span>
                    </td>
                    <td @class(['text-end text-money fw-semibold', 'text-danger' => $s->tipe === 'tarik', 'text-success' => $s->tipe === 'setor'])>
                        {{ $s->tipe === 'tarik' ? '-' : '+' }}@rupiah($s->jumlah)
                    </td>
                    <td class="text-end text-money">@rupiah($s->saldo_setelah)</td>
                    <td class="text-end d-print-none">
                        <a href="{{ route('simpanan.show', $s) }}" class="btn btn-nm btn-icon btn-sm" aria-label="Bukti transaksi {{ $s->kode_transaksi }}">
                            <i class="bi bi-receipt" aria-hidden="true"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
