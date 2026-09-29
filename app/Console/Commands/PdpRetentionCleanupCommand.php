<?php

namespace App\Console\Commands;

use App\Http\Controllers\PrivateDocumentController;
use App\Models\AuditLog;
use App\Models\Pengaduan;
use App\Support\AuditLogger;
use Illuminate\Console\Command;

class PdpRetentionCleanupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pdp:retention-cleanup {--days=365 : Masa retensi dalam hari sebelum data pribadi pengaduan dianonimkan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Anonimisasi data pribadi pengaduan masyarakat yang telah selesai diproses dan melewati masa retensi sesuai UU PDP Pasal 42-44';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = max((int) $this->option('days'), 30);
        $cutoffDate = now()->subDays($days);

        $anonymizedComplaints = 0;

        Pengaduan::query()
            ->where('status', 'Selesai Diproses')
            ->where('nama', '!=', 'Pelapor (Diarsipkan PDP)')
            ->where('created_at', '<', $cutoffDate)
            ->chunkById(100, function ($complaints) use (&$anonymizedComplaints): void {
                foreach ($complaints as $complaint) {
                    PrivateDocumentController::deleteStoredFile($complaint->foto);

                    $complaint->update([
                        'nama' => 'Pelapor (Diarsipkan PDP)',
                        'telepon' => '-',
                        'foto' => '-',
                    ]);

                    $anonymizedComplaints++;
                }
            });

        // Retensi log audit minimal 5 tahun sesuai PP 71/2019 & UU PDP
        $prunedAuditLogs = AuditLog::where('created_at', '<', now()->subYears(5))->delete();

        if ($anonymizedComplaints > 0 || $prunedAuditLogs > 0) {
            AuditLogger::log(
                action: 'retention_cleanup',
                auditableType: 'System',
                description: 'Menjalankan kebijakan retensi & anonimisasi data pribadi otomatis',
                metadata: [
                    'retention_days' => $days,
                    'anonymized_pengaduan' => $anonymizedComplaints,
                    'pruned_audit_logs' => $prunedAuditLogs,
                ]
            );
        }

        $this->info("Retensi PDP selesai: {$anonymizedComplaints} pengaduan dianonimkan.");

        return self::SUCCESS;
    }
}
