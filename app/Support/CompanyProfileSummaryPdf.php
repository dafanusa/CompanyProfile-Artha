<?php

namespace App\Support;

use Illuminate\Support\Str;

/** A single A4 page using only built-in PDF fonts and optional JPEG covers. */
final class CompanyProfileSummaryPdf
{
    public function render(array $data, callable $jpeg): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '', // Page resources depend on the available covers.
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
        ];
        $images = '';
        $page = "0.04 0.09 0.16 rg 0 731 595 111 re f\n";
        $page .= "0.42 0.91 0.72 rg\n".$this->line('PROFIL PERUSAHAAN', 42, 802, 10, 60, true);
        $page .= "1 1 1 rg\n".$this->line($data['companyName'], 42, 772, 19, 38, true);
        $page .= $this->line($data['operationalRegion'], 42, 750, 10, 76);

        $page .= "0.04 0.09 0.16 rg\n";
        $intro = $data['profileTabs']->first()?->narrative ?: ($data['settings']['company_tagline'] ?? '');
        $lines = explode("\n", wordwrap(Str::ascii(Str::squish(strip_tags($intro))), 90, "\n", true), 3);
        foreach ($lines as $index => $line) {
            $page .= $this->line($line, 42, 705 - 14 * $index, 10, 90);
        }

        if ($data['services']->isNotEmpty()) {
            $page .= $this->line('Layanan', 42, 644, 13, 50, true);
            foreach ($data['services']->take(6)->values() as $index => $service) {
                $page .= $this->line($service->title, 42 + 260 * ($index % 2), 625 - 14 * intdiv($index, 2), 9, 48);
            }
        }

        if ($data['projects']->isNotEmpty()) {
            $page .= $this->line('Aktivitas Proyek Terbaru', 42, 565, 13, 50, true);
        }
        foreach ($data['projects']->values() as $index => $project) {
            $y = 490 - $index * 74;
            $page .= "0.95 0.97 0.98 rg 42 $y 511 65 re f\n";
            $cover = $jpeg($project->coverPath());
            $size = $cover ? @getimagesizefromstring($cover) : false;
            if ($size && $size[0] && $size[1] && ($size['channels'] ?? 0) === 3) {
                [$width, $height] = $size;
                $scale = min(86 / $width, 55 / $height);
                $w = max(1, (int) ($width * $scale));
                $h = max(1, (int) ($height * $scale));
                $images .= '/I'.$index.' '.(count($objects) + 1).' 0 R ';
                $objects[] = $this->stream($cover, "/Type /XObject /Subtype /Image /Width $width /Height $height /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode");
                $page .= sprintf("q %d 0 0 %d %d %d cm /I%d Do Q\n", $w, $h, 90 - $w / 2, $y + (65 - $h) / 2, $index);
            } else {
                $page .= "0.02 0.47 0.34 rg\n".$this->line(sprintf('%02d', $index + 1), 73, $y + 25, 20, 2, true);
            }
            $page .= "0.04 0.09 0.16 rg\n".$this->line($project->title, 145, $y + 43, 11, 52, true);
            $page .= $this->line(implode(' / ', array_filter([$project->location, $project->completion_year, $project->category?->name])), 145, $y + 28, 9, 80);
            $page .= $this->line($project->short_description, 145, $y + 13, 9, 80);
        }

        $page .= "0.02 0.47 0.34 rg 42 99 511 2 re f\n";
        $page .= $this->line($data['contactPhone'].'  /  '.$data['contactEmail'], 42, 76, 11, 70, true);
        $page .= "0.04 0.09 0.16 rg\n".$this->line($data['officeAddress'], 42, 58, 10, 90);

        $objects[] = $this->stream($page);
        $objects[3] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources '
            ."<< /Font << /F1 4 0 R /F2 5 0 R >> /XObject << $images>> >> /Contents ".count($objects).' 0 R >>';

        // Cross-reference offsets are byte positions, including binary JPEG data.
        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $xref = "0000000000 65535 f \n";
        foreach ($objects as $id => $object) {
            $xref .= sprintf("%010d 00000 n \n", strlen($pdf));
            $pdf .= "$id 0 obj\n$object\nendobj\n";
        }
        $count = count($objects) + 1;

        return $pdf."xref\n0 $count\n".$xref."trailer\n<< /Size $count /Root 1 0 R >>\nstartxref\n".strlen($pdf)."\n%%EOF\n";
    }

    private function stream(string $bytes, string $attributes = ''): string
    {
        return "<< $attributes /Length ".strlen($bytes)." >>\nstream\n".$bytes."\nendstream";
    }

    private function line(?string $value, int $x, int $y, int $size, int $limit, bool $bold = false): string
    {
        $text = Str::limit(Str::squish(strip_tags($value ?? '')), $limit, '…', preserveWords: true);
        $text = addcslashes(mb_convert_encoding($text, 'Windows-1252', 'UTF-8'), "\\()\000..\037");
        $font = $bold ? 'F2' : 'F1';

        return "BT /$font $size Tf $x $y Td ($text) Tj ET\n";
    }
}
