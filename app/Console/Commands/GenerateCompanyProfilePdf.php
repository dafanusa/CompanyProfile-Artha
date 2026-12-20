<?php

namespace App\Console\Commands;

use App\Support\CompanyProfilePdf;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Throwable;

class GenerateCompanyProfilePdf extends Command
{
    protected $signature = 'compro:generate-pdf {--output= : Optional export path under public/docs/}';

    protected $description = 'Refresh the website Company Profile PDF and optionally export a copy';

    public function handle(CompanyProfilePdf $profile): int
    {
        $output = $this->option('output');
        if ($output && (! preg_match('~^docs/[\w./ -]+\.pdf$~i', $output) || str_contains($output, '..')
            || strcasecmp(basename($output), CompanyProfilePdf::FILENAME) === 0)) {
            $this->error('Use a separate filename such as docs/profile-export.pdf to keep the website URL dynamic.');

            return self::FAILURE;
        }

        try {
            $pdf = $profile->contents();
            $this->line($profile->diagnosis());
            if ($output) {
                $path = public_path($output);
                File::ensureDirectoryExists(dirname($path));
                File::replace($path, $pdf);
            }
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Company Profile PDF: '.($path ?? route('profile.pdf')).' ('.number_format(strlen($pdf) / 1024, 1).' KB)');

        return self::SUCCESS;
    }
}
