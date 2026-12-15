<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\CompanyProfileTab;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyProfileTabController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $tabs = CompanyProfileTab::ordered()->get();

        return view('admin.profile-tabs.index', compact('tabs'));
    }

    public function edit(CompanyProfileTab $profileTab): View
    {
        return view('admin.profile-tabs.form', compact('profileTab'));
    }

    public function update(Request $request, CompanyProfileTab $profileTab): RedirectResponse
    {
        $validated = $request->validate([
            'tab_label' => ['required', 'string', 'max:100'],
            'highlight_metric' => ['nullable', 'string', 'max:100'],
            'highlight_subtitle' => ['nullable', 'string', 'max:150'],
            'title' => ['required', 'string', 'max:200'],
            'narrative' => ['required', 'string'],
            'media_type' => ['required', 'in:image,video'],
            'media_path' => $this->imageUploadRules(),
            'video_url' => ['nullable', 'url', 'max:255'],
            'quote_caption' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['achievements'] = $this->parseLines($request->input('achievements_text'));
        $validated['media_path'] = $this->replacePublicFile($request->file('media_path'), 'profile', $profileTab->media_path);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $profileTab->update($validated);

        return redirect()->route('admin.profile-tabs.index')
            ->with('success', "Tab profil '{$profileTab->tab_label}' berhasil diperbarui.");
    }
}
