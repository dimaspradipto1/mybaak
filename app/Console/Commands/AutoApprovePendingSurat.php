<?php

namespace App\Console\Commands;

use App\Services\AutoApproveSuratService;
use Illuminate\Console\Command;

class AutoApprovePendingSurat extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'surat:auto-approve
        {--no-archive : Hanya ubah status tanpa upload PDF ke Google Drive}
        {--force-rearchive : Regenerate ulang semua berkas PDF surat diterima ke Google Drive}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Otomatis menyetujui surat pending > 3 hari dan mengarsipkan PDF surat diterima ke Google Drive';

    /**
     * Execute the console command.
     */
    public function handle(AutoApproveSuratService $service): int
    {
        $withArchive = !$this->option('no-archive');
        $forceRearchive = (bool) $this->option('force-rearchive');

        $result = $service->approvePending(
            withArchive: $withArchive,
            archiveLimit: 0,
            forceRearchive: $forceRearchive
        );

        $this->info(sprintf(
            'Auto-approve & arsip selesai: %d Surat Aktif, %d Surat Akademik disetujui (%d berkas diarsipkan ke Google Drive).',
            $result['surat_aktif'],
            $result['surat_akademik'],
            $result['archived']
        ));

        return self::SUCCESS;
    }
}
