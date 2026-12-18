<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Pesan yang sama ditampilkan untuk email terdaftar maupun tidak, agar
     * form ini tidak bisa dipakai untuk menebak email anggota.
     */
    public function store(ForgotPasswordRequest $request): RedirectResponse
    {
        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()->withInput()
                ->withErrors(['email' => 'Mohon tunggu sebelum meminta tautan reset lagi.']);
        }

        return back()->with('status', 'Jika email tersebut terdaftar, tautan reset kata sandi telah dikirim.');
    }
}
