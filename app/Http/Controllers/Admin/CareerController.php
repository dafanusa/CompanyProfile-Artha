<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\CareerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CareerController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $careers = Career::withCount('applications')->ordered()->paginate(10, ['*'], 'jobs_page');
        $applications = CareerApplication::with('career')
            ->latest()
            ->paginate(10, ['*'], 'apps_page');

        return view('admin.careers.index', compact('careers', 'applications'));
    }

    public function create(): View
    {
        return view('admin.careers.form', ['career' => new Career(['is_active' => true, 'employment_type' => 'Full-Time'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCareer($request);
        $data['slug'] = $this->generateUniqueSlug(Career::class, $data['title']);
        $data['responsibilities'] = $this->parseLines($request->input('responsibilities_text'));
        $data['requirements'] = $this->parseLines($request->input('requirements_text'));
        $data['is_active'] = $request->boolean('is_active');

        Career::create($data);

        return redirect()->route('admin.careers.index')
            ->with('success', 'Lowongan karir berhasil ditambahkan.');
    }

    public function edit(Career $career): View
    {
        return view('admin.careers.form', compact('career'));
    }

    public function update(Request $request, Career $career): RedirectResponse
    {
        $data = $this->validateCareer($request);
        $data['slug'] = $this->generateUniqueSlug(Career::class, $data['title'], $career->id);
        $data['responsibilities'] = $this->parseLines($request->input('responsibilities_text'));
        $data['requirements'] = $this->parseLines($request->input('requirements_text'));
        $data['is_active'] = $request->boolean('is_active');

        $career->update($data);

        return redirect()->route('admin.careers.index')
            ->with('success', 'Lowongan karir berhasil diperbarui.');
    }

    public function destroy(Career $career): RedirectResponse
    {
        $career->delete();

        return redirect()->route('admin.careers.index')
            ->with('success', 'Lowongan karir berhasil dihapus.');
    }

    public function updateApplicationStatus(Request $request, CareerApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['new', 'reviewed', 'shortlisted', 'rejected'])],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $application->update($validated);

        return back()->with('success', 'Status pelamar berhasil diperbarui.');
    }

    public function destroyApplication(CareerApplication $application): RedirectResponse
    {
        if ($application->cv_path && File::exists(public_path($application->cv_path))) {
            File::delete(public_path($application->cv_path));
        }

        $application->delete();

        return back()->with('success', 'Data lamaran berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCareer(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'department' => ['required', 'string', 'max:120'],
            'employment_type' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:150'],
            'experience_level' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'closing_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
