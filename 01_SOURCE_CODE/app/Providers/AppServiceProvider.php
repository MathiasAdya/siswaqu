<?php

namespace App\Providers;

use App\Models\Pengajaran;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Guru hanya boleh mengelola nilai/laporan pengajaran miliknya sendiri (FR-07/FR-08).
        Gate::define('kelola-nilai', fn (User $user, Pengajaran $pengajaran) => $user->role === 'guru'
            && $user->guru !== null
            && $user->guru->id === $pengajaran->guru_id);
    }
}
