<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('ai:retrain {--include-base-dataset} {--dry-run}', function () {
    if (! config('services.ai_retrain.enabled')) {
        $this->error('AI retraining is disabled. Set AI_RETRAIN_ENABLED=true first.');

        return 1;
    }

    $manifest = storage_path('app/dataset/dataset.csv');
    $imageRoot = storage_path('app/private/scans');
    if (! is_dir(dirname($manifest))) {
        mkdir(dirname($manifest), 0750, true);
    }

    $handle = fopen($manifest, 'wb');
    fputcsv($handle, ['scan_id', 'image_filename', 'label', 'confidence_score', 'created_at']);
    DB::table('scans')
        ->whereIn('status', ['accepted', 'success'])
        ->where('consent_training', true)
        ->whereIn('cnn_label', ['luka', 'obat', 'tidak_relevan'])
        ->orderBy('id')
        ->cursor()
        ->each(function (object $scan) use ($handle): void {
            fputcsv($handle, [
                $scan->id,
                basename($scan->image_path),
                $scan->cnn_label,
                $scan->confidence_score,
                $scan->created_at,
            ]);
        });
    fclose($handle);

    $python = config('services.ai_retrain.python');
    $command = [
        $python,
        base_path('train_retrain.py'),
        '--manifest', $manifest,
        '--image-root', $imageRoot,
    ];
    if ($this->option('include-base-dataset')) {
        $command[] = '--include-base-dataset';
    }
    if ($this->option('dry-run')) {
        $command[] = '--dry-run';
    }

    $this->info('Manifest dibuat: '.$manifest);
    $commandOutput = $this;
    $process = new Process($command, base_path());
    $process->setTimeout(3600);
    $process->run(function (string $type, string $buffer) use ($commandOutput): void {
        $commandOutput->output->write($buffer);
    });

    if (! $process->isSuccessful()) {
        $this->error('Retraining gagal dengan exit code '.$process->getExitCode());

        return $process->getExitCode() ?: 1;
    }

    $this->info('Retraining selesai. Restart FastAPI agar model baru dimuat.');

    return 0;
})->purpose('Retrain CNN from consented user scans');
