<?php

namespace App\Support;

use App\Models\Certification;
use App\Models\ClientPartner;
use App\Models\CompanyProfileTab;
use App\Models\Equipment;
use App\Models\HseActivity;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\WebsiteSetting;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CompanyProfilePdf
{
    public const FILENAME = 'company-profile-pt-artha-buana-primacoal.pdf';

    public function contents(): string
    {
        // Keep one version on disk. Simultaneous downloads share one render.
        $cache = Cache::store('file');

        return $cache->lock('company-profile.render', 90)->block(65, function () use ($cache) {
            $images = [];
            $html = $this->html($images);
            $hash = hash('sha256', $html);
            $cached = $cache->get('company-profile.pdf');
            if (($cached['hash'] ?? null) === $hash) {
                return $cached['pdf'];
            }

            $sources = array_map($this->dataUri(...), $images);
            $pdf = $this->render(strtr($html, $sources));
            $cache->forever('company-profile.pdf', compact('hash', 'pdf'));

            return $pdf;
        });
    }

    private function render(string $html): string
    {
        $document = new Dompdf(['isJavascriptEnabled' => false]);
        $document->setPaper('a4');
        $document->loadHtml($html, 'UTF-8');
        $document->render();

        $canvas = $document->getCanvas();
        $font = $document->getFontMetrics()->getFont('Helvetica');
        $canvas->page_text(487, 805, 'Halaman {PAGE_NUM} / {PAGE_COUNT}', $font, 8, [0.35, 0.42, 0.5]);

        return $document->output();
    }

    private function html(array &$images): string
    {
        $settings = WebsiteSetting::getAllKeyed();
        $tabs = CompanyProfileTab::active()->ordered()->get();

        // Delay image decoding until we know the PDF needs rebuilding.
        $image = function (?string $path) use (&$images): ?string {
            $file = $this->imagePath($path);
            if (! $file) {
                return null;
            }

            $key = 'image:'.hash_file('sha256', $file);
            $images[$key] = $file;

            return $key;
        };

        return view('pdf.company-profile', [
            'settings' => $settings,
            'companyName' => $settings['company_name'] ?? 'PT Artha Buana Primacoal',
            'operationalRegion' => $settings['operational_region'] ?? 'Timika, Papua Tengah',
            'contactPhone' => $settings['contact_phone'] ?? '+62 813-4278-9071',
            'contactEmail' => $settings['contact_email'] ?? 'arthabuana.timika@gmail.com',
            'officeAddress' => $settings['office_address'] ?? 'Kuala Kencana, Kabupaten Mimika, Papua Tengah',
            'sbuBadge' => $settings['footer_sbu_badge'] ?? 'SBU Terdaftar LPJK',
            'kpis' => WebsiteSetting::kpiStats($settings),
            'profileTabs' => $tabs->where('slug', '!=', 'struktur'),
            'structure' => $tabs->firstWhere('slug', 'struktur'),
            'legalities' => CompanyLegalities::rows(),
            'certifications' => Certification::active()->ordered()->get(),
            'services' => Service::active()->ordered()->get(),
            'equipments' => Equipment::active()->ordered()->get(),
            'hseActivities' => HseActivity::active()->ordered()->get(),
            'projects' => Project::active()->with(['category', 'images'])
                ->latest('updated_at')->orderByDesc('id')->limit(6)->get(),
            'teamMembers' => TeamMember::active()->ordered()->get(),
            'partners' => ClientPartner::active()->ordered()->get(),
            'logo' => $image($settings['company_logo'] ?? null),
            'image' => $image,
        ])->render();
    }

    private function imagePath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');
        $uploaded = str_starts_with($path, 'storage/');
        $root = realpath($uploaded ? Storage::disk('public')->path('') : public_path());
        $file = $root ? realpath($root.'/'.($uploaded ? Str::after($path, 'storage/') : $path)) : false;
        if (! $file || ! str_starts_with($file, $root.DIRECTORY_SEPARATOR) || ! is_file($file)
            || ! in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['png', 'jpg', 'jpeg', 'jfif', 'webp', 'svg', 'gif', 'avif'], true)) {
            return null;
        }

        return $file;
    }

    private function dataUri(string $file): string
    {
        $bytes = file_get_contents($file);
        if (str_ends_with(strtolower($file), '.svg')) {
            // Some of the original illustrations contain unescaped ampersands.
            $svg = preg_replace('/&(?!#?\w+;)/', '&amp;', $bytes);

            return 'data:image/svg+xml;base64,'.base64_encode($svg);
        }

        $source = @imagecreatefromstring($bytes);
        if (! $source) {
            return '';
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, 640 / max($width, $height));
        $thumb = imagecreatetruecolor(max(1, round($width * $scale)), max(1, round($height * $scale)));
        imagefill($thumb, 0, 0, imagecolorallocate($thumb, 255, 255, 255));
        imagecopyresampled($thumb, $source, 0, 0, 0, 0, imagesx($thumb), imagesy($thumb), $width, $height);
        ob_start();
        imagejpeg($thumb, null, 85);

        return 'data:image/jpeg;base64,'.base64_encode(ob_get_clean());
    }
}
