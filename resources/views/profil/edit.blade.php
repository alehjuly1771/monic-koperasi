@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <x-page-header title="Profil Saya" :subtitle="$user->roleLabel().' · '.$user->email" />

    <div class="row g-4">
        <div class="col-xl-6">
            <form method="POST" action="{{ route('profil.update') }}" class="card needs-validation" data-once>
                @csrf
                @method('PUT')
                <div class="card-header"><h2 class="card-title">Informasi akun</h2></div>
                <div class="card-body">
                    @if ($user->isStaff())
                        <x-form.input name="name" label="Nama" :value="$user->name" required maxlength="255" autocomplete="name" />
                    @else
                        <div class="mb-3">
                            <span class="form-label d-block">Nama</span>
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="form-text">Perubahan nama dan NIK dilakukan oleh petugas sesuai KTP.</div>
                        </div>
                    @endif
                    <x-form.input name="email" type="email" label="Email" :value="$user->email" required autocomplete="email" />
                    @if ($anggota)
                        <x-form.input name="no_hp" type="tel" label="No. HP" :value="$anggota->no_hp" required pattern="(\+62|62|0)8[0-9]{7,12}" autocomplete="tel" />
                        <x-form.textarea name="alamat" label="Alamat" :value="$anggota->alamat" required maxlength="500" rows="2" />
                    @endif
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Simpan profil</button>
                </div>
            </form>
        </div>

        <div class="col-xl-6">
            <form method="POST" action="{{ route('profil.password') }}" class="card needs-validation" data-once>
                @csrf
                @method('PUT')
                <div class="card-header"><h2 class="card-title">Ganti kata sandi</h2></div>
                <div class="card-body">
                    <x-form.input name="current_password" type="password" label="Kata sandi saat ini" bag="password" required autocomplete="current-password" />
                    <x-form.input name="password" id="password_baru" type="password" label="Kata sandi baru" bag="password" required minlength="8"
                                  autocomplete="new-password" help="Minimal 8 karakter, berisi huruf dan angka." />
                    <x-form.input name="password_confirmation" id="password_baru_konfirmasi" type="password" label="Ulangi kata sandi baru" bag="password"
                                  required autocomplete="new-password" />
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Ganti kata sandi</button>
                </div>
            </form>
        </div>

        @if ($anggota)
            <div class="col-12">
                <section class="card" aria-labelledby="judulKeanggotaan">
                    <div class="card-header"><h2 class="card-title" id="judulKeanggotaan">Data keanggotaan</h2></div>
                    <div class="card-body">
                        <dl class="detail-grid">
                            <div><dt>No. anggota</dt><dd>{{ $anggota->no_anggota ?? '-' }}</dd></div>
                            <div><dt>Status</dt><dd><x-status-badge :status="$anggota->status" :label="$anggota->statusLabel()" /></dd></div>
                            <div><dt>NIK</dt><dd>{{ $anggota->nik }}</dd></div>
                            <div><dt>Bergabung</dt><dd>{{ $anggota->tanggal_bergabung?->translatedFormat('d F Y') ?? '-' }}</dd></div>
                        </dl>
                    </div>
                </section>
            </div>
        @endif
    </div>
@endsection
