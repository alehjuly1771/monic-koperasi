<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profil\UpdatePasswordRequest;
use App\Http\Requests\Profil\UpdateProfilRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function edit(Request $request): View
    {
        return view('profil.edit', [
            'user' => $request->user(),
            'anggota' => $request->user()->anggota,
        ]);
    }

    public function update(UpdateProfilRequest $request): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($request, $user) {
            $originalUser = $user->getOriginal();
            $user->fill($request->safe()->only(['name', 'email']))->save();
            $this->audit->catatPerubahan('profil.ubah', "{$user->name} memperbarui profil", $user, $originalUser);

            if ($anggota = $user->anggota) {
                $originalAnggota = $anggota->getOriginal();
                $anggota->fill($request->safe()->only(['no_hp', 'alamat']))->save();
                $this->audit->catatPerubahan('anggota.ubah', "{$anggota->nama} memperbarui kontak", $anggota, $originalAnggota);
            }
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->update(['password' => $request->validated('password')]);

        $this->audit->catat('profil.password', "{$user->name} mengganti kata sandi", $user);

        return back()->with('success', 'Kata sandi berhasil diganti.');
    }
}
