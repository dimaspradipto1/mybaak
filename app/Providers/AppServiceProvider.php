<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Pagination\Paginator;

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
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::useBootstrap();

        // Auto-heal missing columns if migrations haven't run on production/cPanel
        try {
            if (Schema::hasTable('surat_akademiks') && !Schema::hasColumn('surat_akademiks', 'status')) {
                Schema::table('surat_akademiks', function (Blueprint $table) {
                    $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending')->after('kabauk');
                });
            }
            if (Schema::hasTable('surat_akademiks')) {
                if (!Schema::hasColumn('surat_akademiks', 'no_surat')) {
                    Schema::table('surat_akademiks', function (Blueprint $table) {
                        $table->string('no_surat')->nullable();
                    });
                }
                if (!Schema::hasColumn('surat_akademiks', 'file')) {
                    Schema::table('surat_akademiks', function (Blueprint $table) {
                        $table->string('file')->nullable();
                    });
                }
            }
            if (Schema::hasTable('surat_aktifs')) {
                if (!Schema::hasColumn('surat_aktifs', 'no_surat')) {
                    Schema::table('surat_aktifs', function (Blueprint $table) {
                        $table->string('no_surat')->nullable();
                    });
                }
                if (!Schema::hasColumn('surat_aktifs', 'file')) {
                    Schema::table('surat_aktifs', function (Blueprint $table) {
                        $table->string('file')->nullable();
                    });
                }
            }
            if (Schema::hasTable('profiles')) {
                Schema::table('profiles', function (Blueprint $table) {
                    if (!Schema::hasColumn('profiles', 'nip')) $table->string('nip')->nullable();
                    if (!Schema::hasColumn('profiles', 'nidn')) $table->string('nidn')->nullable();
                    if (!Schema::hasColumn('profiles', 'nuptk')) $table->string('nuptk')->nullable();
                });
            }
        } catch (\Throwable $e) {
            // Silently fail if database is not reachable yet
        }

        // Register Dynamic Gates from Database
        try {
            if (Schema::hasTable('permissions')) {
                $permissions = \App\Models\Permission::all();
                foreach ($permissions as $permission) {
                    Gate::define($permission->slug, function ($user) use ($permission) {
                        return $user->role && $user->role->hasPermission($permission->slug);
                    });
                }
            }
        } catch (\Exception $e) {
            // Silently fail if table doesn't exist yet
        }

        // Grant all permissions to SUPER ADMIN and ADMIN
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('SUPER ADMIN') || $user->hasRole('ADMIN')) {
                return true;
            }
        });

        // View composer for navbar and sidebar notifications
        view()->composer(['layouts.dashboard.navbar', 'layouts.dashboard.sidebar'], function ($view) {
            $pendingSuratAktif = \App\Models\SuratAktif::where('status', 'pending')->count();
            
            $pendingSuratAkademik = 0;
            if (Schema::hasTable('surat_akademiks') && Schema::hasColumn('surat_akademiks', 'status')) {
                $pendingSuratAkademik = \App\Models\SuratAkademik::where('status', 'pending')->count();
            }

            $recentArsip = \App\Models\RekapitulasiArsip::with([
                'skKepanitiaan',
                'lpjKepanitiaan',
                'kurikulum',
                'pedoman',
                'sopAkademik',
                'wasdalbin'
            ])->latest()->take(5)->get();

            $totalPending = $pendingSuratAktif + $pendingSuratAkademik;

            $view->with([
                'pendingSuratAktifCount' => $pendingSuratAktif,
                'pendingSuratAkademikCount' => $pendingSuratAkademik,
                'totalPending' => $totalPending,
                'recentArsip' => $recentArsip
            ]);
        });
    }
}
