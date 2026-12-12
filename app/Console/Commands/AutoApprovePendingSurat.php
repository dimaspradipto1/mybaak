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
    protected $signature = 'surat:auto-approve {--no-archive : Hanya ubah status tanpa upload PDF ke Google Drive}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Otomatis menyetujui (diterima) pengajuan Surat Aktif & Surat Akademik yang masih pending lebih dari 3 hari';

    /**
     * Execute the console command.
     */
    public function handle(AutoApproveSuratService $service): int
    {
        $withArchive = !$this->option('no-archive');
        $result = $service->approvePending(withArchive: $withArchive, archiveLimit: 0);

        $this->info(sprintf(
            'Auto-approve selesai: %d Surat Aktif, %d Surat Akademik disetujui (%d berkas diarsipkan).',
            $result['surat_aktif'],
            $result['surat_akademik'],
            $result['archived']
        ));

        return self::SUCCESS;
    }
}
