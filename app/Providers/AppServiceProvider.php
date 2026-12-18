<?php

namespace App\Providers;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');
        Paginator::useBootstrapFive();
        Paginator::defaultView('pagination.jendela');

        Relation::enforceMorphMap([
            'user' => User::class,
            'anggota' => Anggota::class,
            'simpanan' => Simpanan::class,
            'pinjaman' => Pinjaman::class,
            'angsuran' => Angsuran::class,
        ]);

        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        Gate::define('staff', fn (User $user) => $user->isStaff());
        Gate::define('lihat-laporan', fn (User $user) => $user->isStaff());
        Gate::define('kelola-pengguna', fn (User $user) => $user->isAdmin());
        Gate::define('lihat-audit', fn (User $user) => $user->isAdmin());

        Blade::directive('rupiah', fn (string $nilai) => "<?php echo 'Rp '.number_format((float) ({$nilai}), 0, ',', '.'); ?>");

        View::composer('layouts.app', function ($view) {
            $user = request()->user();

            $view->with('notifikasi', $user?->unreadNotifications()->latest()->limit(8)->get() ?? collect());
        });
    }
}
