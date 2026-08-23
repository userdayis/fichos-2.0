<?php

namespace App\Console\Commands;

use App\Models\Mesa;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MesasGenerateQrs extends Command
{
    protected $signature = 'mesas:generate-qrs
                            {--format=svg : Formato de salida (png|svg)}
                            {--size=300 : Tamaño en píxeles}';

    protected $description = 'Genera códigos QR para todas las mesas activas';

    public function handle(): int
    {
        $format = $this->option('format');
        $size = (int) $this->option('size');

        if (! in_array($format, ['png', 'svg'])) {
            $this->error('Formato inválido. Use png o svg.');
            return Command::FAILURE;
        }

        $mesas = Mesa::where('activa', true)->orderBy('orden')->get();

        if ($mesas->isEmpty()) {
            $this->warn('No hay mesas activas para generar QRs.');
            return Command::SUCCESS;
        }

        Storage::disk('public')->makeDirectory('qrs');
        $bar = $this->output->createProgressBar($mesas->count());
        $bar->start();

        foreach ($mesas as $mesa) {
            $qr = QrCode::size($size)
                ->errorCorrection('H')
                ->margin(2)
                ->format($format)
                ->generate($mesa->codigo_qr);

            Storage::disk('public')->put(
                "qrs/mesa-{$mesa->id}.{$format}",
                $qr
            );

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Generados {$mesas->count()} códigos QR en: storage/app/public/qrs/");

        return Command::SUCCESS;
    }
}