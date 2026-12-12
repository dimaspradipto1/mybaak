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
     * Jalankan auto-approve & auto-arsip secara otomatis (dibatasi cache tiap 1 menit)
     * agar tetap berjalan di shared hosting/cPanel meskipun cron belum aktif.
     */
    public function runIfDue(): void
    {
        try {
            if (!Cache::add(self::CACHE_LOCK_KEY, true, now()->addMinute())) {
                return;
            }

            $this->approvePending(withArchive: true, archiveLimit: 2);
        } catch (\Throwable $e) {
            Log::warning('AutoApproveSuratService::runIfDue error: ' . $e->getMessage());
        }
    }

    /**
     * 1. Setujui otomatis semua pengajuan Surat Aktif & Surat Akademik yang masih pending > 3 hari.
     * 2. Sinkronkan & upload otomatis PDF ke Google Drive untuk semua surat berstatus 'diterima' yang berkasnya belum ada.
     *
     * @param  bool  $withArchive     Otomatis buat & upload PDF ke Google Drive
     * @param  int   $archiveLimit    Batas maksimal arsip per eksekusi (0 = tanpa batas)
     * @param  bool  $forceRearchive  Regenerate ulang berkas yang sudah ada di Google Drive
     * @return array{surat_aktif:int, surat_akademik:int, archived:int}
     */
    public function approvePending(bool $withArchive = true, int $archiveLimit = 0, bool $forceRearchive = false): array
    {
        $cutoff = now()->subDays(self::AUTO_APPROVE_DAYS);
        $aktifApproved = 0;
        $akademikApproved = 0;
        $archivedCount = 0;

        $hasAktif = Schema::hasTable('surat_aktifs') && Schema::hasColumn('surat_aktifs', 'status');
        $hasAkademik = Schema::hasTable('surat_akademiks') && Schema::hasColumn('surat_akademiks', 'status');

        // 1. Auto-approve Surat Aktif (> 3 hari masih pending)
        if ($hasAktif) {
            $aktifApproved = SuratAktif::where('status', 'pending')
                ->whereNotNull('created_at')
                ->where('created_at', '<=', $cutoff)
                ->update(['status' => 'diterima']);
        }

        // 2. Auto-approve Surat Akademik (> 3 hari masih pending)
        if ($hasAkademik) {
            $akademikApproved = SuratAkademik::where('status', 'pending')
                ->whereNotNull('created_at')
                ->where('created_at', '<=', $cutoff)
                ->update(['status' => 'diterima']);
        }

        // 3. Auto-upload PDF ke Google Drive untuk semua surat 'diterima' yang belum punya berkas (atau force)
        if ($withArchive) {
            if ($hasAktif && ($archiveLimit === 0 || $archivedCount < $archiveLimit)) {
                $aktifQuery = SuratAktif::where('status', 'diterima')->latest('id');
                if (!$forceRearchive) {
                    $aktifQuery->where(function ($q) {
                        $q->whereNull('file')->orWhere('file', '');
                    });
                }
                if ($archiveLimit > 0) {
                    $aktifQuery->limit($archiveLimit - $archivedCount);
                }

                $aktifList = $aktifQuery->get();
                if ($aktifList->isNotEmpty()) {
                    $aktifController = app(SuratAktifController::class);
                    foreach ($aktifList as $surat) {
                        if ($archiveLimit > 0 && $archivedCount >= $archiveLimit) {
                            break;
                        }
                        try {
                            if ($aktifController->autoArchiveIfApproved($surat, $forceRearchive)) {
                                $archivedCount++;
                            }
                        } catch (\Throwable $e) {
                            Log::warning('Auto-archive Surat Aktif failed (ID ' . $surat->id . '): ' . $e->getMessage());
                        }
                    }
                }
            }

            if ($hasAkademik && ($archiveLimit === 0 || $archivedCount < $archiveLimit)) {
                $akademikQuery = SuratAkademik::where('status', 'diterima')->latest('id');
                if (!$forceRearchive) {
                    $akademikQuery->where(function ($q) {
                        $q->whereNull('file')->orWhere('file', '');
                    });
                }
                if ($archiveLimit > 0) {
                    $akademikQuery->limit($archiveLimit - $archivedCount);
                }

                $akademikList = $akademikQuery->get();
                if ($akademikList->isNotEmpty()) {
                    $akademikController = app(SuratAkademikController::class);
                    foreach ($akademikList as $surat) {
                        if ($archiveLimit > 0 && $archivedCount >= $archiveLimit) {
                            break;
                        }
                        try {
                            if ($akademikController->autoArchiveIfApproved($surat, $forceRearchive)) {
                                $archivedCount++;
                            }
                        } catch (\Throwable $e) {
                            Log::warning('Auto-archive Surat Akademik failed (ID ' . $surat->id . '): ' . $e->getMessage());
                        }
                    }
                }
            }
        }

        if ($aktifApproved > 0 || $akademikApproved > 0 || $archivedCount > 0) {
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
