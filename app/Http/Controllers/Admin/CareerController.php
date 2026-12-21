<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\CareerApplication;
use App\Support\AdminPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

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
        $this->saveCareer($request, new Career);

        return redirect()->route($request->user()->isSuperAdmin() ? 'admin.careers.index' : 'admin.careers.create')
            ->with('success', 'Lowongan karir berhasil ditambahkan.');
    }

    public function edit(Career $career): View
    {
        return view('admin.careers.form', compact('career'));
    }

    public function update(Request $request, Career $career): RedirectResponse
    {
        $this->saveCareer($request, $career);

        return redirect()->route('admin.careers.index')
            ->with('success', 'Lowongan karir berhasil diperbarui.');
    }

    public function destroy(Career $career): RedirectResponse
    {
        if ($career->delete() && $career->attachment_path) {
            Storage::disk('local')->delete($career->attachment_path);
        }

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

    private function saveCareer(Request $request, Career $career): void
    {
        $fileOnly = $career->exists ? $career->isFileOnly() : $request->boolean(
            'file_only', $request->hasFile('attachment') && ! $request->filled('title')
        );

        $positionRules = [
            'title' => ['required', 'string', 'max:180'],
            'department' => ['required', 'string', 'max:120'],
            'employment_type' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:150'],
            'experience_level' => ['nullable', 'string', 'max:100'],
            'application_documents_text' => ['nullable', 'string'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'requirements_text' => ['nullable', 'string'],
            'closing_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];

        $data = $request->validate([
            ...($fileOnly ? [] : $positionRules),
            'attachment' => [
                'bail', $fileOnly && ! $career->attachment_path ? 'required' : 'nullable',
                'file', 'max:'.(Career::MAX_ATTACHMENT_MB * 1024),
                'mimetypes:image/jpeg,image/png,image/webp,application/pdf',
            ],
            'remove_attachment' => [$fileOnly ? 'prohibited' : 'nullable', 'boolean'],
        ], [
            'attachment.required' => 'Pilih poster atau PDF lowongan terlebih dahulu.',
            'remove_attachment.prohibited' => 'Pilih file pengganti atau hapus pengumuman dari daftar Karir.',
            'attachment.mimetypes' => 'Gunakan poster JPG, PNG, WebP atau dokumen PDF.',
            'attachment.max' => 'Ukuran poster atau PDF maksimal '.Career::MAX_ATTACHMENT_MB.' MB.',
            'attachment.uploaded' => 'Lampiran gagal diunggah. Periksa ukuran file dan coba lagi.',
        ]);

        if ($fileOnly) {
            // These columns are NOT NULL. An empty title distinguishes a standalone announcement.
            $data['title'] = $data['department'] = $data['employment_type'] = $data['location'] = '';
            $data['slug'] = $career->slug ?? 'karir-'.Str::uuid();
        } else {
            $data['slug'] = $this->generateUniqueSlug(Career::class, $data['title'], $career->id);
            $data['application_documents'] = $this->parseLines($data['application_documents_text'] ?? null);
            $data['requirements'] = $this->parseLines($data['requirements_text'] ?? null);
        }
        $data['is_active'] = $request->boolean('is_active', $fileOnly && ($career->is_active ?? true));
        unset($data['application_documents_text'], $data['requirements_text'], $data['attachment'], $data['remove_attachment']);

        $previous = $career->attachment_path;
        $file = $request->file('attachment');
        if ($file) {
            $data['attachment_path'] = $this->storeAttachment($file);
        } elseif ($request->boolean('remove_attachment')) {
            $data['attachment_path'] = null;
        }

        try {
            $career->fill($data)->saveOrFail();
        } catch (Throwable $exception) {
            if ($file) {
                Storage::disk('local')->delete($data['attachment_path']);
            }
            throw $exception;
        }

        if ($previous && $previous !== $career->attachment_path) {
            Storage::disk('local')->delete($previous);
        }
    }

    private function storeAttachment(UploadedFile $file): string
    {
        if ($file->getMimeType() === 'application/pdf') {
            $path = $file->storeAs('careers', Str::uuid().'.pdf', 'local');
        } else {
            try {
                $image = AdminPhoto::encode($file);
            } catch (InvalidArgumentException $exception) {
                throw ValidationException::withMessages(['attachment' => $exception->getMessage()]);
            }

            $path = 'careers/'.Str::uuid().'.webp';
            if (! Storage::disk('local')->put($path, $image)) {
                $path = false;
            }
        }

        if (! $path) {
            throw ValidationException::withMessages(['attachment' => 'Lampiran lowongan gagal disimpan.']);
        }

        return $path;
    }
}
