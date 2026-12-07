<?php

namespace App\Jobs;

use App\Models\ForecastProcess;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Process\Process;
use Throwable;

class JalankanPipelinePrediksi implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 900;
    public int $tries = 1;

    public function __construct(
        public int $forecastProcessId
    ) {}

    public function handle(): void
    {
        $record = ForecastProcess::findOrFail(
            $this->forecastProcessId
        );

        $record->update([
            'status' => 'berjalan',
            'pesan' => 'Pipeline sedang dijalankan.',
            'waktu_mulai' => now(),
        ]);

        try {
            $projectDir = base_path('..');
            $scriptPath = $projectDir . '/ml-api/pipeline_operasional.py';

            $process = new Process(
                ['python', $scriptPath],
                $projectDir . '/ml-api'
            );

            $process->setTimeout(900);
            $process->mustRun();

            $record->update([
                'status' => 'berhasil',
                'pesan' => 'Pipeline dan impor forecast berhasil.',
                'waktu_selesai' => now(),
            ]);
        } catch (Throwable $e) {
            $record->update([
                'status' => 'gagal',
                'pesan' => $e->getMessage(),
                'waktu_selesai' => now(),
            ]);

            throw $e;
        }
    }
}