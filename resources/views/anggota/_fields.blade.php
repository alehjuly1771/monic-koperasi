{{-- Field data diri anggota, dipakai di registrasi publik serta form tambah/ubah anggota. --}}
<div class="row">
    <x-form.input class="col-md-6 mb-3" name="nama" label="Nama lengkap (sesuai KTP)" :value="$anggota?->nama" required maxlength="255" autocomplete="name" />
    <x-form.input class="col-md-6 mb-3" name="nik" label="NIK" :value="$anggota?->nik" required inputmode="numeric" pattern="[0-9]{16}" maxlength="16"
                  help="16 digit sesuai KTP." />

    <x-form.select class="col-md-4 mb-3" name="jenis_kelamin" label="Jenis kelamin" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']"
                   :value="$anggota?->jenis_kelamin" placeholder="Pilih..." required />
    <x-form.input class="col-md-4 mb-3" name="tempat_lahir" label="Tempat lahir" :value="$anggota?->tempat_lahir" required maxlength="100" />
    <x-form.input class="col-md-4 mb-3" name="tanggal_lahir" type="date" label="Tanggal lahir" :value="$anggota?->tanggal_lahir?->format('Y-m-d')"
                  required max="{{ now()->subYears(17)->format('Y-m-d') }}" />

    <x-form.input class="col-md-6 mb-3" name="no_hp" type="tel" label="No. HP" :value="$anggota?->no_hp" required autocomplete="tel"
                  pattern="(\+62|62|0)8[0-9]{7,12}" help="Contoh: 081234567890" />
    <x-form.input class="col-md-6 mb-3" name="pekerjaan" label="Pekerjaan" :value="$anggota?->pekerjaan" maxlength="100" />

    <x-form.textarea class="col-12 mb-3" name="alamat" label="Alamat" :value="$anggota?->alamat" required maxlength="500" rows="2" />
</div>
