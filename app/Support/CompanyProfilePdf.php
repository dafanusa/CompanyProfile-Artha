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
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class CompanyProfilePdf
{
    public const FILENAME = 'company-profile-pt-artha-buana-primacoal.pdf';

    private string $stage = 'data website';

    private ?string $problem = null;

    public function diagnosis(): string
    {
        return $this->problem ?? 'PDF utama siap.';
    }

    public static function rendererAvailable(): bool
    {
        // File Manager deployments can supply a separate Composer bundle without
        // replacing the application's vendor/autoload.php or its package metadata.
        try {
            if (class_exists(Dompdf::class)) {
                return true;
            }

            foreach (['resources', 'vendor'] as $directory) {
                $bundle = base_path($directory.'/company-profile-pdf');
                if (is_file($bundle.'/autoload.php') && is_file($bundle.'/dompdf/dompdf/src/Dompdf.php')) {
                    require_once $bundle.'/autoload.php';

                    return class_exists(Dompdf::class);
                }
            }
        } catch (Throwable $error) {
            // An incomplete upload must also leave the admin dashboard accessible.
            report($error);
        }

        return false;
    }

    public function contents(): string
    {
        $this->problem = null;
        $this->stage = 'data website';
        $data = $this->data();

        try {
            $this->stage = 'pustaka Dompdf';
            if (! static::rendererAvailable()) {
                throw new RuntimeException('Dompdf belum tersedia. Jalankan composer install atau periksa paket resources/company-profile-pdf.');
            }

            return $this->primaryPdf($data);
        } catch (Throwable $error) {
            // Keep the underlying exception in the server log, never in the public response.
            report($error);
            $cause = $error->getPrevious() ?? $error;
            $this->problem = sprintf('PDF ringkas aktif. Periksa %s (%s, %s baris %d).',
                $this->stage, class_basename($cause), basename($cause->getFile()), $cause->getLine());

            return (new CompanyProfileSummaryPdf)->render($data, $this->jpeg(...));
        }
    }

    private function primaryPdf(array $data): string
    {
        $this->stage = 'cache file Laravel';
        $cache = Cache::store('file');

        return $cache->lock('company-profile.render', 90)->block(65, function () use ($cache, $data) {
            $this->stage = 'template dan gambar profil';
            $images = [];
            $html = $this->html($data, $images);
            $this->stage = 'pembacaan cache PDF';
            $hash = hash('sha256', $html);
            $cached = $cache->get('company-profile.pdf');
            if (($cached['hash'] ?? null) === $hash) {
                return $cached['pdf'];
            }

            $this->stage = 'pengolahan gambar PHP GD';
            $sources = array_map($this->dataUri(...), $images);
            $pdf = $this->render(strtr($html, $sources));
            $this->stage = 'penyimpanan cache PDF';
            $cache->forever('company-profile.pdf', compact('hash', 'pdf'));

            return $pdf;
        });
    }

    private function render(string $html): string
    {
        // Shared hosting may restrict the system temp directory or make vendor read-only.
        $this->stage = 'izin tulis storage/framework/cache';
        $directory = storage_path('framework/cache/company-profile');
        File::ensureDirectoryExists($directory);
        $this->stage = 'pembuatan dokumen oleh Dompdf';
        $document = new Dompdf([
            'isJavascriptEnabled' => false,
            'tempDir' => $directory,
            'fontCache' => $directory,
        ]);
        $document->setPaper('a4');
        $document->loadHtml($html, 'UTF-8');
        $document->render();

        $canvas = $document->getCanvas();
        $font = $document->getFontMetrics()->getFont('Helvetica');
        $canvas->page_text(487, 805, 'Halaman {PAGE_NUM} / {PAGE_COUNT}', $font, 8, [0.35, 0.42, 0.5]);

        return $document->output();
    }

    private function data(): array
    {
        $settings = WebsiteSetting::getAllKeyed();
        $tabs = CompanyProfileTab::active()->ordered()->get();

        return [
            'settings' => $settings,
            'companyName' => $settings['company_name'] ?? 'PT Artha Buana Primacoal',
            'operationalRegion' => $settings['operational_region'] ?? 'Timika, Papua Tengah',
            'contactPhone' => $settings['contact_phone'] ?? '+62 821-4898-6990',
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
        ];
    }

    private function html(array $data, array &$images): string
    {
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

        return view('pdf.company-profile', $data + [
            'logo' => $image($data['settings']['company_logo'] ?? null),
            'image' => $image,
        ])->render();
    }

    private function jpeg(?string $path): ?string
    {
        try {
            $file = $this->imagePath($path);
            if (! $file || strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'svg') {
                return null;
            }

            return $this->jpegBytes(file_get_contents($file)) ?: null;
        } catch (Throwable) {
            // A missing or unreadable image must not prevent the summary from downloading.
            return null;
        }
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
        if (! $file || ! str_starts_with($file, $root.DIRECTORY_SEPARATOR) || ! is_file($file) || ! is_readable($file)) {
            return null;
        }

        $formats = ['jpg', 'jpeg', 'jfif', 'svg'];
        if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
            array_push($formats, 'png', 'gif', 'avif');
            if (function_exists('imagecreatefromwebp')) {
                $formats[] = 'webp';
            }
        }

        return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), $formats, true) ? $file : null;
    }

    private function dataUri(string $file): string
    {
        $bytes = file_get_contents($file);
        if (str_ends_with(strtolower($file), '.svg')) {
            // Some of the original illustrations contain unescaped ampersands.
            $svg = preg_replace('/&(?!#?\w+;)/', '&amp;', $bytes);

            return 'data:image/svg+xml;base64,'.base64_encode($svg);
        }

        $jpeg = $this->jpegBytes($bytes);

        return $jpeg === '' ? '' : 'data:image/jpeg;base64,'.base64_encode($jpeg);
    }

    private function jpegBytes(string $bytes): string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagejpeg')) {
            // Dompdf can embed JPEG files directly without GD.
            return str_starts_with($bytes, "\xff\xd8\xff") ? $bytes : '';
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
        try {
            imagejpeg($thumb, null, 85);

            return (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }
}
