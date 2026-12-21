<?php

namespace App\Http\Controllers;

use App\Mail\CareerApplicationNotification;
use App\Models\Career;
use App\Models\CareerApplication;
use App\Models\WebsiteSetting;
use App\Services\GoogleDriveUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CareerController extends Controller
{
    public function index(Request $request): View
    {
        $settings = WebsiteSetting::getAllKeyed();
        $activeDepartment = trim((string) $request->query('departemen', ''));

        [$announcements, $allCareers] = Career::active()->ordered()->get()
            ->partition(fn (Career $career) => $career->isFileOnly());
        $departments = $allCareers->pluck('department')->filter()->unique()->values();
        if (! $departments->containsStrict($activeDepartment)) {
            $activeDepartment = '';
        }

        $careers = $activeDepartment !== ''
            ? $allCareers->where('department', $activeDepartment)->values()
            : $allCareers;

        return view('frontend.pages.careers', compact(
            'settings',
            'careers',
            'allCareers',
            'announcements',
            'departments',
            'activeDepartment'
        ));
    }

    public function attachment(Request $request, Career $career): BinaryFileResponse
    {
        $user = $request->user();
        abort_unless($career->is_active || ($user?->is_active && $user->isSuperAdmin()), 404);

        $disk = Storage::disk('local');
        abort_unless($career->attachment_path && $disk->exists($career->attachment_path), 404);

        $pdf = $career->hasPdfAttachment();

        return response()->file($disk->path($career->attachment_path), [
            'Content-Type' => $pdf ? 'application/pdf' : 'image/webp',
            'Content-Disposition' => 'inline; filename="'.$career->slug.($pdf ? '.pdf' : '.webp').'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ])->setPrivate();
    }

    public function apply(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'career_id' => ['nullable', 'integer', Rule::exists('careers', 'id')->whereNot('title', '')],
            'position_title' => ['required_without:career_id', 'nullable', 'string', 'max:150'],
            'full_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'min:6', 'max:40', 'regex:/^[0-9+\-\s().]+$/'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'domicile' => ['nullable', 'string', 'max:150'],
            'experience_summary' => ['required', 'string', 'max:3000'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'phone.regex' => 'Format nomor HP / WhatsApp tidak valid.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'experience_summary.required' => 'Ringkasan pengalaman & keahlian wajib diisi.',
            'cv.mimes' => 'File CV harus berformat PDF, DOC, atau DOCX.',
            'cv.max' => app()->getLocale() === 'en'
                ? 'The CV file must not exceed 10 MB.'
                : 'Ukuran file CV maksimal 10 MB.',
        ]);

        $career = ! empty($validated['career_id']) ? Career::find($validated['career_id']) : null;
        $positionTitle = $career?->title ?? ($validated['position_title'] ?: 'Lamaran Umum');

        $cvPath = null;
        $cvOriginalName = null;
        $driveFileId = null;
        $driveFileUrl = null;
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $cvOriginalName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType() ?: 'application/octet-stream';
            $cvPath = 'storage/' . $file->store('cv', 'public');

            $driveFilename = Str::slug($validated['full_name']) . '-' . Str::slug($positionTitle) . '-' . now()->format('YmdHis') . '.' . ($file->getClientOriginalExtension() ?: 'pdf');
            $driveResult = app(GoogleDriveUploader::class)->upload(
                public_path($cvPath),
                $driveFilename,
                $mimeType,
                [
                    'applicant_name' => $validated['full_name'],
                    'position_title' => $positionTitle,
                ]
            );
            if ($driveResult) {
                $driveFileId = $driveResult['id'];
                $driveFileUrl = $driveResult['url'];
            }
        }

        $application = CareerApplication::create([
            'career_id' => $career?->id,
            'position_title' => $positionTitle,
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'domicile' => $validated['domicile'] ?? null,
            'experience_summary' => $validated['experience_summary'],
            'cv_path' => $cvPath,
            'cv_original_name' => $cvOriginalName,
            'drive_file_id' => $driveFileId,
            'drive_file_url' => $driveFileUrl,
            'status' => 'new',
        ]);

        $recipientEmail = WebsiteSetting::getValue('contact_email') ?: 'arthabuana.timika@gmail.com';
        try {
            Mail::to($recipientEmail)->send(new CareerApplicationNotification($application));
        } catch (\Throwable $e) {
            report($e);
        }

        $msg = app()->getLocale() === 'en'
            ? 'Thank you! Your application has been received by our HR team.'
            : 'Terima kasih! Lamaran Anda telah kami terima dan akan ditinjau oleh tim HRD kami.';

        return redirect(route('careers.index') . '#lamaran-karir')
            ->with('career_success', $msg);
    }
}
