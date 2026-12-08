<?php

namespace App\Providers;

use App\Models\BahanBaku;
use App\Models\JadwalPiketKantin;
use App\Models\Menu;
use App\Models\SetoranPemasok;
use App\Models\TransaksiPenjualan;
use App\Policies\CanteenResourcePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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

        // Cegah N+1 lazy loading pada lingkungan pengembangan & pengujian
        Model::preventLazyLoading(! app()->isProduction());

        Gate::policy(Menu::class, CanteenResourcePolicy::class);
        Gate::policy(BahanBaku::class, CanteenResourcePolicy::class);
        Gate::policy(JadwalPiketKantin::class, CanteenResourcePolicy::class);
        Gate::policy(TransaksiPenjualan::class, CanteenResourcePolicy::class);
        Gate::policy(SetoranPemasok::class, CanteenResourcePolicy::class);
    }
}
