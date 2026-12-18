<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('lihat-audit');

        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'aksi' => ['nullable', Rule::in(array_keys(AuditLog::daftarAksi()))],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $log = AuditLog::with('user:id,name,role')
            ->when($filter['aksi'] ?? null, fn ($q, $v) => $q->where('aksi', $v))
            ->when($filter['q'] ?? null, fn ($q, $v) => $q->where(fn ($s) => $s->where('deskripsi', 'like', "%{$v}%")->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$v}%"))))
            ->when($filter['dari'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($filter['sampai'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->latest('created_at')->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.audit.index', compact('log', 'filter'));
    }

    public function show(AuditLog $auditLog): View
    {
        Gate::authorize('lihat-audit');

        $auditLog->load('user:id,name,role');

        $kunci = AuditLog::urutkanAtribut(array_values(array_unique(array_merge(
            array_keys($auditLog->data_lama ?? []),
            array_keys($auditLog->data_baru ?? []),
        ))));

        return view('admin.audit.show', [
            'log' => $auditLog,
            'kunci' => $kunci,
            // Ada data lama berarti log ini mencatat perubahan (sebelum/sesudah).
            'adaPerubahan' => ! empty($auditLog->data_lama),
            'subjekUrl' => $auditLog->subjekUrl(),
        ]);
    }
}
