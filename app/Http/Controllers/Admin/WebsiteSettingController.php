<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Support\CompanyLegalities;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class WebsiteSettingController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $groupedSettings = WebsiteSetting::query()
            ->where('key', '!=', CompanyLegalities::KEY)
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('admin.settings.index', compact('groupedSettings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'files.company_logo' => $this->imageUploadRules(),
            'files.hero_background_image' => $this->imageUploadRules(),
            'files.company_profile_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'files.company_video_path' => ['nullable', 'file', 'mimes:mp4,webm,ogg', 'max:102400'],
        ], [
            'files.company_profile_pdf.mimes' => 'Dokumen Company Profile harus berformat PDF.',
            'files.company_profile_pdf.max' => 'Ukuran file Company Profile maksimal 10 MB.',
            'files.company_video_path.mimes' => 'Video profil harus berformat MP4, WebM, atau OGG.',
            'files.company_video_path.max' => 'Ukuran file video maksimal 100 MB.',
        ]);

        $settings = WebsiteSetting::where('key', '!=', CompanyLegalities::KEY)->get()->keyBy('key');
        $inputs = $request->input('settings', []);
        $removeFiles = $request->input('remove_files', []);

        foreach ($settings as $key => $setting) {
            if (in_array($setting->type, ['image', 'file', 'video'], true)) {
                if (! empty($removeFiles[$key])) {
                    $this->deletePublicFile($setting->value);
                    $setting->value = null;
                    $setting->save();
                    continue;
                }

                if ($request->hasFile("files.{$key}")) {
                    $file = $request->file("files.{$key}");
                    $folder = match ($setting->type) {
                        'file' => 'documents',
                        'video' => 'videos',
                        default => 'settings',
                    };
                    $setting->value = $this->replacePublicFile($file, $folder, $setting->value, photo: $setting->type === 'image');
                    $setting->save();
                }
                continue;
            }

            if ($setting->type === 'json') {
                $cards = $request->input("json_settings.{$key}");
                if (is_array($cards)) {
                    $setting->value = json_encode(array_values($cards), JSON_UNESCAPED_UNICODE);
                    $setting->save();
                } elseif (array_key_exists($key, $inputs)) {
                    $setting->value = $inputs[$key];
                    $setting->save();
                }
                continue;
            }

            if (array_key_exists($key, $inputs)) {
                $setting->value = $inputs[$key];
                $setting->save();
            }
        }

        Cache::forget('website_settings.all');

        return back()->with('success', 'Pengaturan website berhasil disimpan dan langsung diterapkan ke halaman publik.');
    }
}
