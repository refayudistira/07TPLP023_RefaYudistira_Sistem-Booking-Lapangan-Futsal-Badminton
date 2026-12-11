<?php

namespace App\Console\Commands;

use App\Models\Payment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MigratePaymentProofsToPrivate extends Command
{
    protected $signature = 'courtease:migrate-payment-proofs {--dry-run : Periksa file lama tanpa memindahkannya}';

    protected $description = 'Pindahkan bukti pembayaran lama dari public storage ke private storage.';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');
        $migrated = 0;
        $alreadyPrivate = 0;
        $missing = 0;
        $dryRun = (bool) $this->option('dry-run');

        Payment::query()
            ->whereNotNull('proof_path')
            ->orderBy('id')
            ->chunkById(100, function ($payments) use ($public, $private, $dryRun, &$migrated, &$alreadyPrivate, &$missing) {
                foreach ($payments as $payment) {
                    $path = ltrim((string) $payment->proof_path, '/');

                    // Hanya izinkan file pada direktori bukti pembayaran.
                    if (! str_starts_with($path, 'payment-proofs/') || str_contains($path, '..') || str_contains($path, '\\')) {
                        $this->warn("Lewati payment #{$payment->id}: path tidak berada di direktori payment-proofs.");
                        continue;
                    }

                    if ($private->exists($path)) {
                        $alreadyPrivate++;
                        if ($public->exists($path)) {
                            if ($this->sameFileContents($public->get($path), $private->get($path))) {
                                if (! $dryRun) {
                                    $public->delete($path);
                                }
                            } else {
                                $this->warn("Salinan publik dan privat berbeda untuk payment #{$payment->id}; salinan publik tidak dihapus otomatis.");
                            }
                        }
                        continue;
                    }

                    if (! $public->exists($path)) {
                        $missing++;
                        $this->warn("File bukti pembayaran tidak ditemukan untuk payment #{$payment->id}.");
                        continue;
                    }

                    if ($dryRun) {
                        $this->line("Akan dipindahkan: {$path}");
                        $migrated++;
                        continue;
                    }

                    $contents = $public->get($path);
                    if (! $private->put($path, $contents) || ! $private->exists($path)
                        || ! $this->sameFileContents($contents, $private->get($path))) {
                        $private->delete($path);
                        $this->error("Gagal memverifikasi salinan privat untuk payment #{$payment->id}; file publik dipertahankan.");
                        continue;
                    }

                    // Hapus salinan publik hanya setelah isi file privat terbukti identik.
                    $public->delete($path);
                    $migrated++;
                }
            });

        $this->info(($dryRun ? 'Simulasi selesai.' : 'Migrasi selesai.'));
        $this->line("Dipindahkan/siap dipindahkan: {$migrated}");
        $this->line("Sudah privat: {$alreadyPrivate}");
        $this->line("File hilang: {$missing}");

        return $missing > 0 ? self::FAILURE : self::SUCCESS;
    }

    protected function sameFileContents(string $source, string $destination): bool
    {
        return hash_equals(hash('sha256', $source), hash('sha256', $destination));
    }
}
