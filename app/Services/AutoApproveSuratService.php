<?php

namespace App\Services;

use App\Http\Controllers\SuratAkademikController;
use App\Http\Controllers\SuratAktifController;
use App\Models\SuratAkademik;
use App\Models\SuratAktif;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AutoApproveSuratService
{
    public const AUTO_APPROVE_DAYS = 3;
    private const CACHE_LOCK_KEY = 'mybaak_surat_auto_approve_throttle';

    /**
     * Jalankan auto-approve secara otomatis (dibatasi cache setiap 5 menit)
     * agar tetap berjalan di shared hosting/cPanel meskipun cron belum aktif.
     */
    public function runIfDue(): void
    {
        try {
            if (!Cache::add(self::CACHE_LOCK_KEY, true, now()->addMinutes(5))) {
                return;
            }

            $this->approvePending(withArchive: true, archiveLimit: 2);
        } catch (\Throwable $e) {
            Log::warning('AutoApproveSuratService::runIfDue error: ' . $e->getMessage());
        }
    }

    /**
     * Setujui otomatis semua pengajuan Surat Aktif & Surat Akademik
     * yang masih berstatus pending lebih dari 3 hari sejak dibuat.
     *
     * @param  bool  $withArchive   Otomatis buat & upload PDF ke Google Drive jika belum ada
     * @param  int   $archiveLimit  Batas maksimal arsip per eksekusi (0 = tanpa batas)
     * @return array{surat_aktif:int, surat_akademik:int, archived:int}
     */
    public function approvePending(bool $withArchive = true, int $archiveLimit = 0): array
    {
        $cutoff = now()->subDays(self::AUTO_APPROVE_DAYS);
        $aktifApproved = 0;
        $akademikApproved = 0;
        $archivedCount = 0;

        // 1. Auto-approve Surat Aktif
        if (Schema::hasTable('surat_aktifs') && Schema::hasColumn('surat_aktifs', 'status')) {
            $pendingAktif = SuratAktif::where('status', 'pending')
                ->whereNotNull('created_at')
                ->where('created_at', '<=', $cutoff)
                ->get();

            if ($pendingAktif->isNotEmpty()) {
                $aktifController = $withArchive ? app(SuratAktifController::class) : null;

                foreach ($pendingAktif as $surat) {
                    $surat->update(['status' => 'diterima']);
                    $aktifApproved++;

                    if ($withArchive && ($archiveLimit === 0 || $archivedCount < $archiveLimit)) {
                        try {
                            if ($aktifController->autoArchiveIfApproved($surat)) {
                                $archivedCount++;
                            }
                        } catch (\Throwable $e) {
                            Log::warning('Auto-approve archive Surat Aktif failed (ID ' . $surat->id . '): ' . $e->getMessage());
                        }
                    }
                }
            }
        }

        // 2. Auto-approve Surat Akademik
        if (Schema::hasTable('surat_akademiks') && Schema::hasColumn('surat_akademiks', 'status')) {
            $pendingAkademik = SuratAkademik::where('status', 'pending')
                ->whereNotNull('created_at')
                ->where('created_at', '<=', $cutoff)
                ->get();

            if ($pendingAkademik->isNotEmpty()) {
                $akademikController = $withArchive ? app(SuratAkademikController::class) : null;

                foreach ($pendingAkademik as $surat) {
                    $surat->update(['status' => 'diterima']);
                    $akademikApproved++;

                    if ($withArchive && ($archiveLimit === 0 || $archivedCount < $archiveLimit)) {
                        try {
                            if ($akademikController->autoArchiveIfApproved($surat)) {
                                $archivedCount++;
                            }
                        } catch (\Throwable $e) {
                            Log::warning('Auto-approve archive Surat Akademik failed (ID ' . $surat->id . '): ' . $e->getMessage());
                        }
                    }
                }
            }
        }

        if ($aktifApproved > 0 || $akademikApproved > 0) {
            Log::info('AutoApproveSuratService executed', [
                'surat_aktif_approved' => $aktifApproved,
                'surat_akademik_approved' => $akademikApproved,
                'archived' => $archivedCount,
            ]);
        }

        return [
            'surat_aktif' => $aktifApproved,
            'surat_akademik' => $akademikApproved,
            'archived' => $archivedCount,
        ];
    }
}
