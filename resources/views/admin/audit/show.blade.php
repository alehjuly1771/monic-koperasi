@extends('layouts.app')

@section('title', 'Detail Aktivitas')

@section('content')
    @php($AuditLog = \App\Models\AuditLog::class)

    <x-page-header :title="$log->aksiLabel()" :subtitle="$log->created_at->translatedFormat('l, d F Y, H:i:s')"
                   :back="route('audit.index')" back-label="Audit log" />

    <div class="row g-4">
        <div class="col-xl-4">
            <section class="card h-100" aria-labelledby="judulInfo">
                <div class="card-header"><h2 class="card-title" id="judulInfo">Informasi</h2></div>
                <div class="card-body">
                    <dl class="detail-list mb-0">
                        <dt>Keterangan</dt>
                        <dd>{{ $log->deskripsi }}</dd>

                        <dt>Modul</dt>
                        <dd>{{ $log->modul() }}</dd>

                        <dt>Dilakukan oleh</dt>
                        <dd>{{ $log->user?->name ?? 'Sistem (otomatis)' }}@if ($log->user) <span class="cell-sub">{{ $log->user->roleLabel() }}</span>@endif</dd>

                        @if ($log->subjek_type)
                            <dt>Data terkait</dt>
                            <dd>
                                @if ($subjekUrl)
                                    <a href="{{ $subjekUrl }}">{{ $log->subjekLabel() }}</a>
                                @else
                                    {{ $log->subjekLabel() }} <span class="cell-sub">Halaman data tidak tersedia</span>
                                @endif
                            </dd>
                        @endif

                        <dt>Alamat IP</dt>
                        <dd>{{ $log->ip_address ?? '-' }}</dd>

                        <dt>Perangkat</dt>
                        <dd class="small text-muted text-break">{{ $log->user_agent ?: '-' }}</dd>
                    </dl>
                </div>
            </section>
        </div>

        <div class="col-xl-8">
            <section class="card h-100" aria-labelledby="judulData">
                <div class="card-header">
                    <h2 class="card-title" id="judulData">{{ $adaPerubahan ? 'Perubahan data' : 'Data yang dicatat' }}</h2>
                </div>
                @if (empty($kunci))
                    <x-empty-state icon="bi-database" message="Aktivitas ini tidak mencatat data." />
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <caption class="visually-hidden">{{ $adaPerubahan ? 'Nilai sebelum dan sesudah perubahan' : 'Data yang dicatat' }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Data</th>
                                    @if ($adaPerubahan)
                                        <th scope="col">Sebelum</th>
                                        <th scope="col">Sesudah</th>
                                    @else
                                        <th scope="col">Nilai</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kunci as $k)
                                    <tr>
                                        <th scope="row" class="fw-semibold text-nowrap">{{ $AuditLog::labelAtribut($k) }}</th>
                                        @if ($adaPerubahan)
                                            <td class="text-muted text-break">{{ $log->formatNilai($k, $log->data_lama[$k] ?? null) }}</td>
                                            <td class="fw-semibold text-break">{{ $log->formatNilai($k, $log->data_baru[$k] ?? null) }}</td>
                                        @else
                                            <td class="text-break">{{ $log->formatNilai($k, $log->data_baru[$k] ?? null) }}</td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
