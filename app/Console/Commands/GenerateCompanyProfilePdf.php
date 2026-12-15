<?php

namespace App\Console\Commands;

use App\Models\Certification;
use App\Models\ClientPartner;
use App\Models\CompanyProfileTab;
use App\Models\HseActivity;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\WebsiteSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class GenerateCompanyProfilePdf extends Command
{
    protected $signature = 'compro:generate-pdf {--output= : Custom output path relative to public/}';

    protected $description = 'Generate professional corporate Company Profile PDF from live website data & legality records';

    public function handle(): int
    {
        $settings = WebsiteSetting::getAllKeyed();
        $companyName = $settings['company_name'] ?? 'PT Artha Buana Primacoal';
        $rawRegion = $settings['operational_region'] ?? 'Timika, Papua Tengah';
        $operationalRegion = trim(preg_replace('/\s*[•\-|]?\s*Indonesia Timur/iu', '', $rawRegion) ?: 'Timika, Papua Tengah');
        $contactPhone = $settings['contact_phone'] ?? '+62 813-4278-9071';
        $contactEmail = $settings['contact_email'] ?? 'arthabuana.timika@gmail.com';
        $officeAddress = $settings['office_address'] ?? 'Kawasan Kuala Kencana, Distrik Kuala Kencana, Kabupaten Mimika, Papua Tengah 99968, Indonesia';
        $sbuBadge = $settings['footer_sbu_badge'] ?? 'SBU Terdaftar LPJK';

        $kpisRaw = is_array($settings['kpi_stats'] ?? null) ? $settings['kpi_stats'] : [];
        $kpis = ! empty($kpisRaw) ? array_slice($kpisRaw, 0, 4) : [
            ['value' => '45+', 'label' => 'Proyek Selesai'],
            ['value' => '12+ Th', 'label' => 'Pengalaman'],
            ['value' => 'Zero LTI', 'label' => 'Rekam K3L'],
            ['value' => '100%', 'label' => 'Armada Mandiri'],
        ];

        $profileTabs = CompanyProfileTab::active()->ordered()->get();
        $sejarahTab = $profileTabs->first(fn ($t) => str_contains(strtolower($t->tab_label), 'sejarah')) ?? $profileTabs->first();
        $visiTab = $profileTabs->first(fn ($t) => str_contains(strtolower($t->tab_label), 'visi')) ?? $profileTabs->skip(1)->first();

        $legalities = [
            ['label_id' => 'Akte Pendirian', 'label_en' => 'Deed of Establishment', 'value' => 'Notaris PUSPO ADI Cahyono, SH., M.Kn'],
            ['label_id' => 'Akte Perubahan', 'label_en' => 'Change Deed', 'value' => 'Notaris AJI SUSANTO, S.H., M.KN'],
            ['label_id' => 'SK Kehakiman', 'label_en' => 'Judicial Certificate', 'value' => 'AHU-AH.01.09-0365633 TAHUN 2025'],
            ['label_id' => 'SIUP', 'label_en' => 'SIUP', 'value' => '510/054-DPMPTSP/PB/2026'],
            ['label_id' => 'NIB', 'label_en' => 'NIB', 'value' => '1276000122694'],
            ['label_id' => 'SIUJK', 'label_en' => 'SIUJK', 'value' => '050/SIUJK/DPMPTSP/2026'],
            ['label_id' => 'Domisili', 'label_en' => 'Domicile', 'value' => '474.4/002/DW/2026'],
            ['label_id' => 'NPWP', 'label_en' => 'NPWP', 'value' => '74.277.430.0-953.000'],
        ];

        $certifications = Certification::active()->ordered()->get()->each(function ($c) {
            $c->badgeDataUri = $this->toDataUri($c->badge_image);
        });

        $services = Service::active()->ordered()->take(6)->get();
        $hseActivities = HseActivity::active()->ordered()->take(3)->get();

        $featuredProjects = Project::active()->with('category')->ordered()->take(6)->get()->each(function ($p) {
            $p->thumbDataUri = $this->toDataUri($p->featured_image);
        });

        $teamMembers = TeamMember::active()->ordered()->take(4)->get()->each(function ($m) {
            $m->photoDataUri = $this->toDataUri($m->photo);
        });

        $partners = ClientPartner::active()->ordered()->get()->each(function ($p) {
            $p->logoDataUri = $this->toDataUri($p->logo);
        });

        $logoDataUri = $this->toDataUri($settings['company_logo'] ?? 'images/logo-arthabuana.png');

        $html = view('pdf.company-profile', compact(
            'companyName',
            'operationalRegion',
            'contactPhone',
            'contactEmail',
            'officeAddress',
            'sbuBadge',
            'kpis',
            'sejarahTab',
            'visiTab',
            'legalities',
            'certifications',
            'services',
            'hseActivities',
            'featuredProjects',
            'teamMembers',
            'partners',
            'logoDataUri',
        ))->render();

        $tmpHtml = storage_path('app/compro-build.html');
        File::ensureDirectoryExists(dirname($tmpHtml));
        File::put($tmpHtml, $html);

        $relOutput = $this->option('output') ?: ($settings['company_profile_pdf'] ?? 'docs/company-profile-pt-artha-buana-primacoal.pdf');
        if (! str_starts_with($relOutput, 'docs/')) {
            $relOutput = 'docs/company-profile-pt-artha-buana-primacoal.pdf';
        }
        $pdfPath = public_path($relOutput);
        File::ensureDirectoryExists(dirname($pdfPath));

        $browser = $this->detectBrowserBinary();
        if (! $browser) {
            $this->error('Chrome or Microsoft Edge executable not found to render PDF.');
            return self::FAILURE;
        }

        $fileUrl = 'file:///' . str_replace('\\', '/', $tmpHtml);
        $process = new Process([
            $browser,
            '--headless',
            '--disable-gpu',
            '--no-sandbox',
            '--no-pdf-header-footer',
            '--print-to-pdf=' . $pdfPath,
            $fileUrl,
        ]);
        $process->setTimeout(60);
        $process->run();

        @unlink($tmpHtml);

        if (! $process->isSuccessful() || ! file_exists($pdfPath) || filesize($pdfPath) < 5000) {
            $this->error('Failed to generate PDF: ' . $process->getErrorOutput());
            return self::FAILURE;
        }

        $this->info("Generated Company Profile PDF: {$pdfPath} (" . number_format(filesize($pdfPath) / 1024, 1) . " KB)");

        return self::SUCCESS;
    }

    private function detectBrowserBinary(): ?string
    {
        $candidates = [
            'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe',
            'C:\Program Files\Microsoft\Edge\Application\msedge.exe',
            'C:\Program Files\Google\Chrome\Application\chrome.exe',
            'C:\Program Files (x86)\Google\Chrome\Application\chrome.exe',
        ];

        foreach ($candidates as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    private function toDataUri(?string $relativePath, int $maxWidth = 900): ?string
    {
        if (! $relativePath) {
            return null;
        }

        $fullPath = public_path(ltrim($relativePath, '/\\'));
        if (! is_file($fullPath)) {
            return null;
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if ($ext === 'svg') {
            return 'data:image/svg+xml;base64,' . base64_encode((string) file_get_contents($fullPath));
        }

        if (function_exists('imagecreatefromstring') && in_array($ext, ['jpg', 'jpeg', 'jfif', 'png', 'webp'], true)) {
            $raw = @file_get_contents($fullPath);
            $img = $raw ? @imagecreatefromstring($raw) : false;
            if ($img !== false) {
                $w = imagesx($img);
                $h = imagesy($img);
                if ($w > $maxWidth) {
                    $newW = $maxWidth;
                    $newH = max(1, (int) round($h * ($maxWidth / $w)));
                    $dst = imagecreatetruecolor($newW, $newH);
                    if ($ext === 'png') {
                        imagealphablending($dst, false);
                        imagesavealpha($dst, true);
                        $trans = imagecolorallocatealpha($dst, 255, 255, 255, 127);
                        imagefill($dst, 0, 0, $trans);
                    }
                    imagecopyresampled($dst, $img, 0, 0, 0, 0, $newW, $newH, $w, $h);
                    ob_start();
                    if ($ext === 'png') {
                        imagepng($dst, null, 6);
                        $mime = 'image/png';
                    } else {
                        imagejpeg($dst, null, 82);
                        $mime = 'image/jpeg';
                    }
                    $bytes = (string) ob_get_clean();
                    imagedestroy($dst);
                    imagedestroy($img);

                    return 'data:' . $mime . ';base64,' . base64_encode($bytes);
                }
                imagedestroy($img);
            }
        }

        $mime = match ($ext) {
            'png' => 'image/png',
            'jpg', 'jpeg', 'jfif' => 'image/jpeg',
            'webp' => 'image/webp',
            default => mime_content_type($fullPath) ?: 'application/octet-stream',
        };

        return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($fullPath));
    }
}
